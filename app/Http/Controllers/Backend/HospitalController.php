<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\HospitalDataTable;
use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Doctor;
use App\Models\Facility;
use App\Models\Hospital;
use App\Models\ImagePresets;
use App\Models\Location;
use App\Models\Specialty;
use App\Traits\CommonTrait;
use App\Traits\ImageGenTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class HospitalController extends Controller
{
    use CommonTrait, ImageGenTrait;

    public $path = 'upload/hospital/thumbnail/';

    public $branch_path = 'upload/branch/thumbnail/';

    public $image_preset;

    public $image_preset_main;

    /**
     * Display a listing of hospitals.
     */
    public function __construct()
    {
        $this->image_preset = ImagePresets::whereIn('id', [4, 12])->get();
        $this->image_preset_main = ImagePresets::find(14);
        if (! File::exists($this->path)) {
            File::makeDirectory($this->path, 0755, true, true);
        }
        if (! File::exists($this->branch_path)) {
            File::makeDirectory($this->branch_path, 0755, true, true);
        }
    }

    public function index(HospitalDataTable $dataTable)
    {
        return $this->executeWithNotification(
            function () use ($dataTable) {
                return $dataTable->render('backend.hospital.index');
            },
            '', // No success message needed
            'Failed to load hospitals.'
        );
    }

    /**
     * Show the form for creating a new hospital.
     */
    public function create()
    {
        $specialties = Specialty::where('status', 0)->pluck('name', 'id');

        $facilities = Facility::where('status', 0)->pluck('name', 'id');
        $locations = Location::where('status', 0)->pluck('name', 'id');
        $doctors = Doctor::select('id', DB::raw("CONCAT(first_name, ' ', COALESCE(middle_name, ''), ' ', last_name) AS name"))
            ->where('status', 0)
            ->pluck('name', 'id');

        return view('backend.hospital.create_hospital', compact('specialties', 'facilities', 'locations', 'doctors'));
    }

    /**
     * Store a newly created hospital.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:255',
            'year_established' => 'nullable|digits:4|integer',
            'number_of_beds' => 'nullable|integer',
            'rating' => 'nullable|numeric|min:0|max:5',
            'logo' => 'nullable|mimes:jpeg,jpg,png|max:4096',
            'image' => 'nullable|mimes:jpeg,jpg,png|max:4096',
            'small_image' => 'nullable|mimes:jpeg,jpg,png|max:4096',

            'specialty_ids' => 'nullable|array',
            'specialty_ids.*' => 'integer|exists:specialties,id',

            'facilities_ids' => 'nullable|array',
            'facilities_ids.*' => 'integer|exists:facilities,id',

            'location_ids' => 'nullable|array',
            'location_ids.*' => 'integer|exists:locations,id',

            'doctor_ids' => 'nullable|array',
            'doctor_ids.*' => 'integer|exists:doctors,id',
        ]);

        return $this->executeWithNotification(
            function () use ($request) {

                $data = $request->all();

                $data['slug'] = Str::slug($request->name);

                $data['specialty_ids'] = $this->serializeIds($request->input('specialty_ids', []));
                $data['facilities_ids'] = $this->serializeIds($request->input('facilities_ids', []));
                $data['location_ids'] = $this->serializeIds($request->input('location_ids', []));
                $data['doctor_ids'] = $this->serializeIds($request->input('doctor_ids', []));

                $data['featured'] = $request->boolean('featured');
                $data['status'] = $request->boolean('status');

                if ($request->hasFile('image')) {
                    $data['image'] = $this->imageGenrator(
                        $request->file('image'),
                        $this->image_preset_main,
                        $this->image_preset,
                        $this->path
                    );
                }

                if ($request->hasFile('small_image')) {
                    $data['small_image'] = $this->imageGenrator(
                        $request->file('small_image'),
                        $this->image_preset_main,
                        [],
                        $this->path
                    );
                }

                if ($request->hasFile('logo')) {
                    $data['logo'] = $this->imageGenrator(
                        $request->file('logo'),
                        $this->image_preset_main,
                        [],
                        $this->path
                    );
                }

                Hospital::create($data);
            },
            'Hospital Added Successfully',
            'Failed to add hospital.'
        );
    }

    /**
     * Show a specific hospital.
     */
    public function show(Hospital $hospital)
    {
        return view('backend.hospital.show', compact('hospital'));
    }

    /**
     * Show the form for editing a hospital.
     */
    public function edit(Hospital $hospital)
    {
        $specialties = Specialty::where('status', 0)->pluck('name', 'id');
        $facilities = Facility::where('status', 0)->pluck('name', 'id');
        $locations = Location::where('status', 0)->pluck('name', 'id');
        $doctors = Doctor::select('id', DB::raw("CONCAT(first_name, ' ', COALESCE(middle_name, ''), ' ', last_name) AS name"))
            ->where('status', 0)
            ->pluck('name', 'id');

        return view('backend.hospital.edit_hospital', compact('hospital', 'specialties', 'facilities', 'locations', 'doctors'));
    }

    /**
     * Update a hospital.
     */
    public function update(Request $request, Hospital $hospital)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:255',
            'year_established' => 'nullable|digits:4|integer',
            'number_of_beds' => 'nullable|integer',
            'rating' => 'nullable|numeric|min:0|max:5',
            'logo' => 'nullable|mimes:jpeg,jpg,png|max:4096',
            'image' => 'nullable|mimes:jpeg,jpg,png|max:4096',
            'small_image' => 'nullable|mimes:jpeg,jpg,png|max:4096',

            'specialty_ids' => 'nullable|array',
            'specialty_ids.*' => 'integer|exists:specialties,id',

            'facilities_ids' => 'nullable|array',
            'facilities_ids.*' => 'integer|exists:facilities,id',

            'location_ids' => 'nullable|array',
            'location_ids.*' => 'integer|exists:locations,id',

            'doctor_ids' => 'nullable|array',
            'doctor_ids.*' => 'integer|exists:doctors,id',

            'branches' => 'nullable|array',
            'branches.*.id' => 'nullable|integer',
            'branches.*.name' => 'nullable|string|max:100',
            'branches.*.address' => 'nullable|string',
            'branches.*.image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        return $this->executeWithNotification(
            function () use ($request, $hospital) {
                $data = $request->all();
                $data['slug'] = Str::slug($request->name);

                $data['specialty_ids'] = $this->serializeIds($request->input('specialty_ids', []));
                $data['facilities_ids'] = $this->serializeIds($request->input('facilities_ids', []));
                $data['location_ids'] = $this->serializeIds($request->input('location_ids', []));
                $data['doctor_ids'] = $this->serializeIds($request->input('doctor_ids', []));

                $data['featured'] = $request->boolean('featured');
                $data['status'] = $request->boolean('status');

                if ($request->hasFile('image')) {
                    $data['image'] = $this->imageGenrator(
                        $request->file('image'),
                        $this->image_preset_main,
                        $this->image_preset,
                        $this->path
                    );
                } else {
                    $data['image'] = $hospital->image;
                }

                if ($request->hasFile('small_image')) {
                    $data['small_image'] = $this->imageGenrator(
                        $request->file('small_image'),
                        $this->image_preset_main,
                        [],
                        $this->path
                    );
                } else {
                    $data['small_image'] = $hospital->small_image;
                }

                if ($request->hasFile('logo')) {
                    $data['logo'] = $this->imageGenrator(
                        $request->file('logo'),
                        $this->image_preset_main,
                        [],
                        $this->path
                    );
                } else {
                    $data['logo'] = $hospital->logo;
                }

                $hospital->update($data);
                $this->syncBranches($request, $hospital);
                $hospital->meta()->updateOrCreate([
                    'metable_id' => $hospital->id,
                    'metable_type' => Hospital::class,
                ], [
                    'meta_title' => $request->meta_title ?? '',
                    'meta_description' => $request->meta_description ?? '',
                    'meta_keywords' => $request->meta_keywords ?? '',
                ]);
            },
            'Hospital Updated Successfully',
            'Failed to update hospital.'
        );
    }

    private function serializeIds(array $ids): ?string
    {
        $ids = array_filter($ids, static fn ($id) => $id !== null && $id !== '');

        return empty($ids) ? null : implode(',', $ids);
    }

    /**
     * Create, update and delete the hospital's branches from the submitted form rows.
     */
    private function syncBranches(Request $request, Hospital $hospital): void
    {
        if (! $request->has('branches')) {
            return;
        }

        $submittedIds = [];
        $files = $request->file('branches', []);

        foreach ($request->input('branches', []) as $index => $data) {
            $attributes = [
                'name' => $data['name'] ?? null,
                'address' => $data['address'] ?? null,
                'hospital_id' => $hospital->id,
            ];

            if (isset($files[$index]['image'])) {
                $attributes['image'] = $this->imageGenrator(
                    $files[$index]['image'],
                    $this->image_preset_main,
                    $this->image_preset,
                    $this->branch_path
                );
            }

            if (! empty($data['id'])) {
                $branch = Branch::where('id', $data['id'])
                    ->where('hospital_id', $hospital->id)
                    ->first();

                if ($branch) {
                    $branch->update($attributes);
                    $submittedIds[] = $branch->id;
                }
            } else {
                $submittedIds[] = Branch::create($attributes)->id;
            }
        }

        Branch::where('hospital_id', $hospital->id)
            ->whereNotIn('id', $submittedIds)
            ->delete();
    }
}
