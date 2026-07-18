<?php

namespace App\Console\Commands;

use App\Models\Blog;
use App\Models\Blogcategory;
use App\Models\Blogtag;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class ImportWordPressXml extends Command
{
    protected $signature = 'import:wordpress-xml {--file= : Path to the WordPress XML export file}';

    protected $description = 'Import blog posts, categories, and tags from a WordPress WXR export file';

    public function handle(): void
    {
        $filePath = $this->option('file') ?? 'C:\Users\chama\Downloads\posts.xml';

        if (! file_exists($filePath)) {
            $this->error("File not found: {$filePath}");

            return;
        }

        $this->info('Parsing XML file...');

        $xml = simplexml_load_string(file_get_contents($filePath), 'SimpleXMLElement', LIBXML_NOCDATA);

        if ($xml === false) {
            $this->error('Failed to parse XML file.');

            return;
        }

        $namespaces = $xml->getNamespaces(true);
        $wp = $xml->channel->children($namespaces['wp']);
        $content = $xml->channel->children($namespaces['content']);
        $dc = $xml->channel->children($namespaces['dc']);
        $excerpt = $xml->channel->children($namespaces['excerpt']);

        $this->info('Phase 1: Importing categories and tags...');

        $categoryMap = [];
        $tagMap = [];

        foreach ($xml->channel->item as $item) {
            $itemWP = $item->children($namespaces['wp']);

            if ((string) $itemWP->post_type !== 'post') {
                continue;
            }

            foreach ($item->category as $cat) {
                $domain = (string) $cat['domain'];
                $nicename = (string) $cat['nicename'];
                $catName = (string) $cat;

                if ($domain === 'category') {
                    if (! isset($categoryMap[$nicename])) {
                        $category = Blogcategory::firstOrCreate(
                            ['slug' => $nicename],
                            ['name' => $catName, 'slug' => $nicename, 'status' => 0]
                        );
                        $categoryMap[$nicename] = $category->id;
                        $this->line("  Category: {$catName}");
                    }
                } elseif ($domain === 'post_tag') {
                    if (! isset($tagMap[$nicename])) {
                        $tag = Blogtag::firstOrCreate(
                            ['slug' => $nicename],
                            ['name' => $catName, 'slug' => $nicename, 'status' => 0]
                        );
                        $tagMap[$nicename] = $tag->id;
                        $this->line("  Tag: {$catName}");
                    }
                }
            }
        }

        $this->info('Categories imported: '.count($categoryMap));
        $this->info('Tags imported: '.count($tagMap));

        $this->info('Phase 2: Importing blog posts...');

        $imported = 0;
        $skipped = 0;
        $errors = 0;

        foreach ($xml->channel->item as $item) {
            $itemWP = $item->children($namespaces['wp']);

            if ((string) $itemWP->post_type !== 'post') {
                continue;
            }

            $title = (string) $item->title;
            $slug = (string) $itemWP->post_name;

            if (empty($slug)) {
                $slug = Str::slug($title);
            }

            if (Blog::where('post_slug', $slug)->exists()) {
                $this->warn("  Skipping (exists): {$title}");
                $skipped++;

                continue;
            }

            $fullContent = (string) $item->children($namespaces['content'])->encoded;
            $excerptText = (string) $item->children($namespaces['excerpt'])->encoded;

            if (empty($excerptText)) {
                $excerptText = Str::limit(strip_tags($fullContent), 200);
            }

            $postDate = (string) $itemWP->post_date;
            $status = (string) $itemWP->status === 'publish' ? 0 : 1;

            $categoryIds = [];
            $tagIds = [];

            foreach ($item->category as $cat) {
                $domain = (string) $cat['domain'];
                $nicename = (string) $cat['nicename'];

                if ($domain === 'category' && isset($categoryMap[$nicename])) {
                    $categoryIds[] = $categoryMap[$nicename];
                } elseif ($domain === 'post_tag' && isset($tagMap[$nicename])) {
                    $tagIds[] = $tagMap[$nicename];
                }
            }

            $blogcatId = ! empty($categoryIds) ? $categoryIds[0] : null;
            $postTags = ! empty($tagIds) ? implode(',', $tagIds) : null;

            $imagePath = $this->downloadImage($fullContent, $slug);

            try {
                Blog::create([
                    'blogcat_id' => $blogcatId,
                    'popular' => 0,
                    'user_id' => 1,
                    'post_title' => $title,
                    'post_slug' => $slug,
                    'post_image' => $imagePath,
                    'short_descp' => $excerptText,
                    'long_descp' => $fullContent,
                    'post_tags' => $postTags,
                    'status' => $status,
                    'created_at' => $postDate ?: now(),
                ]);

                $this->line("  Imported: {$title}");
                $imported++;
            } catch (\Exception $e) {
                $this->error("  Error importing '{$title}': {$e->getMessage()}");
                $errors++;
            }
        }

        $this->info('');
        $this->info('Import complete!');
        $this->info("  Imported: {$imported}");
        $this->info("  Skipped (duplicates): {$skipped}");
        $this->info("  Errors: {$errors}");
    }

    private function downloadImage(string $html, string $slug): ?string
    {
        preg_match('/<img[^>]+src=["\']([^"\']+)["\']/i', $html, $matches);

        $imageUrl = $matches[1] ?? null;

        if (empty($imageUrl)) {
            return null;
        }

        try {
            $response = Http::timeout(10)->get($imageUrl);

            if (! $response->successful()) {
                return null;
            }

            $extension = 'jpg';
            $pathInfo = pathinfo(parse_url($imageUrl, PHP_URL_PATH) ?: '');
            if (! empty($pathInfo['extension'])) {
                $ext = strtolower($pathInfo['extension']);
                if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                    $extension = $ext === 'jpeg' ? 'jpg' : $ext;
                }
            }

            $directory = public_path('uploads/blog');
            if (! is_dir($directory)) {
                mkdir($directory, 0755, true);
            }

            $fileName = $slug.'-'.time().'.'.$extension;
            $filePath = $directory.DIRECTORY_SEPARATOR.$fileName;

            file_put_contents($filePath, $response->body());

            return 'uploads/blog/'.$fileName;
        } catch (\Exception $e) {
            return null;
        }
    }
}
