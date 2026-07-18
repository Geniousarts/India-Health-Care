<?php

namespace App\Console\Commands;

use App\Models\Doctor;
use App\Models\Education;
use App\Models\Hospital;
use App\Models\Location;
use App\Models\Service;
use App\Models\Specialty;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class ImportHospitalDoctorXml extends Command
{
    protected $signature = 'import:hospital-doctor-xml
        {--hospitals= : Path to hospitals WordPress XML file}
        {--doctors= : Path to doctors WordPress XML file}
        {--fix-education : Re-import education records for existing doctors}';

    protected $description = 'Import hospitals, doctors, specialties, locations, services, and facilities from WordPress WXR XML exports';

    private array $namespaces;

    private array $attachmentMap = [];

    private array $pgHospitalMap = [];

    private array $pgDoctorMap = [];

    private int $downloadedCount = 0;

    public function handle(): void
    {
        $hospitalsFile = $this->option('hospitals') ?? 'C:\Users\chama\Downloads\hospital.xml';
        $doctorsFile = $this->option('doctors') ?? 'C:\Users\chama\Downloads\doctors.xml';

        if (! file_exists($hospitalsFile)) {
            $this->error("Hospitals XML not found: {$hospitalsFile}");

            return;
        }
        if (! file_exists($doctorsFile)) {
            $this->error("Doctors XML not found: {$doctorsFile}");

            return;
        }

        $this->info('Parsing hospitals XML...');
        $hospitalXml = $this->parseXml($hospitalsFile);
        $hospitalItems = $this->filterItemsByType($hospitalXml, 'hospitals');
        $hospitalAttachments = $this->filterItemsByType($hospitalXml, 'attachment');
        $this->info('  Hospitals: '.count($hospitalItems).', Attachments: '.count($hospitalAttachments));

        $this->info('Parsing doctors XML...');
        $doctorXml = $this->parseXml($doctorsFile);
        $doctorItems = $this->filterItemsByType($doctorXml, 'doctors');
        $doctorAttachments = $this->filterItemsByType($doctorXml, 'attachment');
        $this->info('  Doctors: '.count($doctorItems).', Attachments: '.count($doctorAttachments));

        $this->info('Building attachment image map...');
        foreach (array_merge($hospitalAttachments, $doctorAttachments) as $item) {
            $this->indexAttachment($item);
        }
        $this->info('  Mapped '.count($this->attachmentMap).' attachments');

        $this->info('Phase 1: Importing taxonomy terms...');
        $this->importTaxonomies(array_merge($hospitalItems, $doctorItems));

        $this->info('Phase 2: Importing hospitals...');
        $this->importHospitals($hospitalItems);

        $this->info('Phase 3: Importing doctors...');
        $this->importDoctors($doctorItems);

        if ($this->option('fix-education')) {
            $this->info('Phase 4: Re-importing education for existing doctors...');
            $this->fixEducation($doctorItems);
        }

        $this->info('');
        $this->info('Import complete!');
        $this->info("  Images downloaded: {$this->downloadedCount}");
    }

    private function parseXml(string $filePath): \SimpleXMLElement
    {
        $xml = simplexml_load_string(file_get_contents($filePath), 'SimpleXMLElement', LIBXML_NOCDATA);
        if ($xml === false) {
            $this->error("Failed to parse XML: {$filePath}");
            exit(1);
        }
        $this->namespaces = $xml->getNamespaces(true);

        return $xml;
    }

    private function filterItemsByType(\SimpleXMLElement $xml, string $postType): array
    {
        $items = [];
        foreach ($xml->channel->item as $item) {
            $wp = $item->children($this->namespaces['wp']);
            if ((string) $wp->post_type === $postType) {
                $items[] = $item;
            }
        }

        return $items;
    }

    private function getWP(\SimpleXMLElement $item): \SimpleXMLElement
    {
        return $item->children($this->namespaces['wp']);
    }

    private function getContent(\SimpleXMLElement $item): \SimpleXMLElement
    {
        return $item->children($this->namespaces['content']);
    }

    private function postMeta(\SimpleXMLElement $item, string $key): ?string
    {
        foreach ($item->children($this->namespaces['wp'])->postmeta as $meta) {
            if ((string) $meta->meta_key === $key) {
                return (string) $meta->meta_value;
            }
        }

        return null;
    }

    private function maybeUnserialize(string $value): mixed
    {
        if (preg_match('/^[aOs]:/', $value)) {
            $unserialized = @unserialize($value);
            if ($unserialized !== false) {
                return $unserialized;
            }
        }

        return $value;
    }

    private function getDomainTerms(\SimpleXMLElement $item, string $domain): array
    {
        $terms = [];
        foreach ($item->category as $cat) {
            if ((string) $cat['domain'] === $domain) {
                $terms[(string) $cat['nicename']] = (string) $cat;
            }
        }

        return $terms;
    }

    private function indexAttachment(\SimpleXMLElement $item): void
    {
        $wp = $this->getWP($item);
        $postId = (int) $wp->post_id;
        $url = (string) $wp->attachment_url;

        $guid = (string) $item->guid;
        if (empty($url) && ! empty($guid)) {
            $url = $guid;
        }

        if (! empty($url)) {
            $this->attachmentMap[$postId] = $url;
        }
    }

    private function resolveImage(int $attachmentId): ?string
    {
        return $this->attachmentMap[$attachmentId] ?? null;
    }

    private function importTaxonomies(array $items): void
    {
        $specialtyMap = [];
        $locationMap = [];
        $serviceMap = [];
        $facilityNames = [];

        foreach ($items as $item) {
            foreach ($this->getDomainTerms($item, 'specialities') as $nicename => $name) {
                $specialtyMap[$nicename] = $name;
            }
            foreach ($this->getDomainTerms($item, 'locations') as $nicename => $name) {
                $locationMap[$nicename] = $name;
            }
            foreach ($this->getDomainTerms($item, 'services') as $nicename => $name) {
                $serviceMap[$nicename] = $name;
            }
        }

        $this->info('  Creating '.count($specialtyMap).' specialties...');
        $specialtyIdMap = [];
        foreach ($specialtyMap as $nicename => $name) {
            $specialty = Specialty::firstOrCreate(
                ['slug' => $nicename],
                ['name' => $name, 'slug' => $nicename, 'status' => 0]
            );
            $specialtyIdMap[$nicename] = $specialty->id;
        }

        $this->info('  Creating '.count($locationMap).' locations...');
        $locationIdMap = [];
        foreach ($locationMap as $nicename => $name) {
            $location = Location::firstOrCreate(
                ['slug' => $nicename],
                ['name' => $name, 'slug' => $nicename, 'status' => 0]
            );
            $locationIdMap[$nicename] = $location->id;
        }

        $this->info('  Creating '.count($serviceMap).' services...');
        $serviceIdMap = [];
        foreach ($serviceMap as $nicename => $name) {
            $service = Service::firstOrCreate(
                ['name' => $name],
                ['name' => $name, 'text' => '', 'status' => 0]
            );
            $serviceIdMap[$nicename] = $service->id;
        }

        $this->info('  Creating '.count($facilityNames).' facilities...');

        $this->info('  Imported '.count($specialtyMap).' specialties, '.count($locationMap).' locations, '.count($serviceMap).' services');

        $this->pgHospitalMap['specialties'] = $specialtyIdMap;
        $this->pgHospitalMap['locations'] = $locationIdMap;
        $this->pgHospitalMap['services'] = $serviceIdMap;
        $this->pgDoctorMap['specialties'] = $specialtyIdMap;
        $this->pgDoctorMap['locations'] = $locationIdMap;
        $this->pgDoctorMap['services'] = $serviceIdMap;
    }

    private function importHospitals(array $items): void
    {
        $imported = 0;
        $skipped = 0;
        $errors = 0;

        foreach ($items as $item) {
            $wp = $this->getWP($item);
            $title = (string) $item->title;
            $slug = (string) $wp->post_name;

            if (empty($slug)) {
                $slug = Str::slug($title);
            }

            if (Hospital::where('slug', $slug)->exists()) {
                $this->warn("  Skipping hospital (exists): {$title}");
                $skipped++;

                continue;
            }

            $status = (string) $wp->status === 'publish' ? 0 : 1;

            $hospData = $this->maybeUnserialize((string) ($this->postMeta($item, 'am_hospitals_data') ?? ''));
            $hospData = is_array($hospData) ? $hospData : [];

            $address = $this->postMeta($item, '_address') ?? '';
            $aboutText = $this->postMeta($item, 'about_hospital') ?? '';
            $content = (string) $this->getContent($item)->encoded;
            $fullText = ! empty($aboutText) ? $aboutText : $content;
            $rating = (float) ($this->postMeta($item, 'rating') ?? 0);
            $yearEst = $this->postMeta($item, 'hospital_details_established') ?? null;
            $numBeds = $this->postMeta($item, 'hospital_details_beds') ?? null;
            $featuredHome = $this->postMeta($item, 'featured_home') ?? '';
            $specialityType = $this->postMeta($item, 'speciality') ?? $this->postMeta($item, 'hospital_details_specialty') ?? '';

            $specialtyNicenames = array_keys($this->getDomainTerms($item, 'specialities'));
            $specialtyIds = [];
            foreach ($specialtyNicenames as $nicename) {
                if (isset($this->pgHospitalMap['specialties'][$nicename])) {
                    $specialtyIds[] = $this->pgHospitalMap['specialties'][$nicename];
                }
            }

            $locationNicenames = array_keys($this->getDomainTerms($item, 'locations'));
            $locationIds = [];
            foreach ($locationNicenames as $nicename) {
                if (isset($this->pgHospitalMap['locations'][$nicename])) {
                    $locationIds[] = $this->pgHospitalMap['locations'][$nicename];
                }
            }

            $serviceNicenames = array_keys($this->getDomainTerms($item, 'services'));
            $serviceIds = [];
            foreach ($serviceNicenames as $nicename) {
                if (isset($this->pgHospitalMap['services'][$nicename])) {
                    $serviceIds[] = $this->pgHospitalMap['services'][$nicename];
                }
            }

            $galleryData = $hospData['am_gallery'] ?? [];
            $galleryUrls = [];
            if (is_array($galleryData)) {
                foreach ($galleryData as $gItem) {
                    if (is_array($gItem) && ! empty($gItem['url'])) {
                        $galleryUrls[] = $gItem['url'];
                    }
                }
            }

            $featuredImageId = (int) ($this->postMeta($item, '_thumbnail_id') ?? 0);
            $featuredUrl = $featuredImageId ? $this->resolveImage($featuredImageId) : null;

            $mainImage = null;
            $imageToDownload = $featuredUrl ?: ($galleryUrls[0] ?? null);
            if ($imageToDownload) {
                $mainImage = $this->downloadImage($imageToDownload, 'hospitals', $slug);
            }

            $smallImage = null;
            $smallBannerId = (int) ($this->postMeta($item, 'small_banner') ?? 0);
            $smallBannerUrl = $smallBannerId ? $this->resolveImage($smallBannerId) : null;
            if ($smallBannerUrl) {
                $smallImage = $this->downloadImage($smallBannerUrl, 'hospitals', $slug.'-small');
            }

            $logoUrl = null;
            $logoId = (int) ($this->postMeta($item, 'hospital_details_acc_image') ?? 0);
            $logoAttachmentUrl = $logoId ? $this->resolveImage($logoId) : null;
            if ($logoAttachmentUrl) {
                $logoUrl = $this->downloadImage($logoAttachmentUrl, 'hospitals', $slug.'-logo');
            }

            $shortDesc = $hospData['am_short_description'] ?? '';
            if (empty($shortDesc)) {
                $shortDesc = Str::limit(strip_tags($fullText), 200);
            }

            try {
                Hospital::create([
                    'name' => $title,
                    'slug' => $slug,
                    'phone' => null,
                    'email' => null,
                    'address' => $address,
                    'location_ids' => ! empty($locationIds) ? implode(',', $locationIds) : null,
                    'doctor_ids' => null,
                    'year_established' => $yearEst ? $this->clampYear((int) $yearEst) : null,
                    'number_of_beds' => $numBeds ? (int) $numBeds : null,
                    'facilities_ids' => ! empty($serviceIds) ? implode(',', $serviceIds) : null,
                    'specialty_ids' => ! empty($specialtyIds) ? implode(',', $specialtyIds) : null,
                    'short_description' => $shortDesc,
                    'small_image' => $smallImage,
                    'image' => $mainImage,
                    'logo' => $logoUrl,
                    'text' => $fullText,
                    'rating' => $rating,
                    'featured' => $featuredHome === 'yes' ? 1 : 0,
                    'status' => $status,
                ]);

                $this->line("  Imported hospital: {$title}");
                $imported++;
            } catch (\Exception $e) {
                $this->error("  Error importing hospital '{$title}': {$e->getMessage()}");
                $errors++;
            }
        }

        $this->info("  Hospitals: {$imported} imported, {$skipped} skipped, {$errors} errors");
    }

    private function importDoctors(array $items): void
    {
        $imported = 0;
        $skipped = 0;
        $errors = 0;

        foreach ($items as $item) {
            $wp = $this->getWP($item);
            $title = (string) $item->title;
            $slug = (string) $wp->post_name;

            if (empty($slug)) {
                $slug = Str::slug($title);
            }

            if (Doctor::where('slug', $slug)->exists()) {
                $this->warn("  Skipping doctor (exists): {$title}");
                $skipped++;

                continue;
            }

            $status = (string) $wp->status === 'publish' ? 0 : 1;

            $docData = $this->maybeUnserialize((string) ($this->postMeta($item, 'am_doctors_data') ?? ''));
            $docData = is_array($docData) ? $docData : [];

            $firstName = $docData['am_first_name'] ?? '';
            $lastName = $docData['am_last_name'] ?? '';

            if (empty($firstName) && empty($lastName)) {
                $nameParts = explode(' ', $title, 2);
                $firstName = $nameParts[0] ?? $title;
                $lastName = $nameParts[1] ?? '';
            }
            $firstName = trim(str_replace(['Dr.', 'Dr ', 'Prof.', 'Prof ', 'Mr.', 'Mr '], '', $firstName));

            $gender = $docData['am_gender'] ?? 'male';
            $gender = in_array($gender, ['male', 'female', 'other']) ? $gender : 'male';

            $shortDesc = $docData['am_short_description'] ?? '';
            $content = (string) $this->getContent($item)->encoded;
            $price = $docData['am_starting_price'] ?? null;

            $specialtyNicenames = array_keys($this->getDomainTerms($item, 'specialities'));
            $specialtyIds = [];
            foreach ($specialtyNicenames as $nicename) {
                if (isset($this->pgDoctorMap['specialties'][$nicename])) {
                    $specialtyIds[] = $this->pgDoctorMap['specialties'][$nicename];
                }
            }

            $serviceNicenames = array_keys($this->getDomainTerms($item, 'services'));
            $serviceIds = [];
            foreach ($serviceNicenames as $nicename) {
                if (isset($this->pgDoctorMap['services'][$nicename])) {
                    $serviceIds[] = $this->pgDoctorMap['services'][$nicename];
                }
            }

            $locationNicenames = array_keys($this->getDomainTerms($item, 'locations'));
            $address = ! empty($locationNicenames) ? implode(', ', $locationNicenames) : null;

            $featuredId = (int) ($this->postMeta($item, '_thumbnail_id') ?? 0);
            $profileImage = null;
            if ($featuredId) {
                $imgUrl = $this->resolveImage($featuredId);
                if ($imgUrl) {
                    $profileImage = $this->downloadImage($imgUrl, 'doctors', $slug);
                }
            }

            if (empty($profileImage)) {
                $galleryData = $docData['am_gallery'] ?? [];
                if (is_array($galleryData)) {
                    $firstGallery = reset($galleryData);
                    if (is_array($firstGallery) && ! empty($firstGallery['url'])) {
                        $profileImage = $this->downloadImage($firstGallery['url'], 'doctors', $slug);
                    }
                }
            }

            $isFeatured = (int) ($this->postMeta($item, 'is_featured') ?? 0);

            try {
                $doctor = Doctor::create([
                    'first_name' => $firstName ?: $title,
                    'middle_name' => '',
                    'last_name' => $lastName,
                    'slug' => $slug,
                    'email' => '',
                    'phone' => null,
                    'gender' => $gender,
                    'hospital_id' => 1,
                    'specialty_ids' => $specialtyIds,
                    'service_ids' => $serviceIds,
                    'education_ids' => [],
                    'consultation_price' => $price ? (float) $price : null,
                    'address' => $address,
                    'short_description' => $shortDesc,
                    'text' => $content,
                    'bio' => $content,
                    'rating' => 0,
                    'featured' => $isFeatured,
                    'profile_image' => $profileImage,
                    'status' => $status,
                ]);

                $educationIds = $this->importEducation($doctor->id, $docData);
                if (! empty($educationIds)) {
                    $doctor->update(['education_ids' => $educationIds]);
                }

                $this->line("  Imported doctor: {$title}");
                $imported++;
            } catch (\Exception $e) {
                $this->error("  Error importing doctor '{$title}': {$e->getMessage()}");
                $errors++;
            }
        }

        $this->info("  Doctors: {$imported} imported, {$skipped} skipped, {$errors} errors");
    }

    private function importEducation(int $doctorId, array $docData): array
    {
        $educationIds = [];
        $educationEntries = $docData['am_education'] ?? [];

        if (! is_array($educationEntries)) {
            return [];
        }

        foreach ($educationEntries as $entry) {
            if (! is_array($entry)) {
                continue;
            }

            $degree = mb_substr($entry['degree_title'] ?? '', 0, 255);
            $institution = mb_substr($entry['institute_name'] ?? '', 0, 255);
            $yearCompleted = $entry['ending_date'] ?? null;

            if (empty($degree) && empty($institution)) {
                continue;
            }

            if ($yearCompleted && preg_match('/^\d{4}$/', $yearCompleted)) {
                $yearCompleted = (int) $yearCompleted;
            } else {
                $yearCompleted = null;
            }

            try {
                $education = Education::create([
                    'doctor_id' => $doctorId,
                    'degree' => $degree,
                    'institution' => $institution,
                    'field_of_study' => '',
                    'year_completed' => $yearCompleted,
                    'text' => $entry['degree_description'] ?? '',
                    'status' => 0,
                ]);
                $educationIds[] = $education->id;
            } catch (\Exception $e) {
                $this->warn("    Education skipped for doctor {$doctorId}: {$e->getMessage()}");
            }
        }

        return $educationIds;
    }

    private function fixEducation(array $items): void
    {
        $updated = 0;

        foreach ($items as $item) {
            $wp = $this->getWP($item);
            $slug = (string) $wp->post_name;

            $doctor = Doctor::where('slug', $slug)->first();
            if (! $doctor) {
                continue;
            }

            $docData = $this->maybeUnserialize((string) ($this->postMeta($item, 'am_doctors_data') ?? ''));
            $docData = is_array($docData) ? $docData : [];

            $educationIds = $this->importEducation($doctor->id, $docData);
            if (! empty($educationIds)) {
                $doctor->update(['education_ids' => $educationIds]);
            }

            $updated++;
        }

        $this->info("  Education updated for {$updated} doctors");
    }

    private function clampYear(int $year): ?int
    {
        return ($year >= 1800 && $year <= 2155) ? $year : null;
    }

    private function downloadImage(string $url, string $subdir, string $slug): ?string
    {
        try {
            $response = Http::timeout(15)->get($url);

            if (! $response->successful()) {
                return null;
            }

            $extension = 'jpg';
            $pathInfo = pathinfo(parse_url($url, PHP_URL_PATH) ?: '');
            if (! empty($pathInfo['extension'])) {
                $ext = strtolower($pathInfo['extension']);
                if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                    $extension = $ext === 'jpeg' ? 'jpg' : $ext;
                }
            }

            $directory = public_path("uploads/{$subdir}");
            if (! is_dir($directory)) {
                mkdir($directory, 0755, true);
            }

            $fileName = $slug.'-'.time().'.'.$extension;
            $filePath = $directory.DIRECTORY_SEPARATOR.$fileName;

            file_put_contents($filePath, $response->body());

            $this->downloadedCount++;

            return "uploads/{$subdir}/{$fileName}";
        } catch (\Exception $e) {
            return null;
        }
    }
}
