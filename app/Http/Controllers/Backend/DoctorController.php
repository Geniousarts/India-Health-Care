<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\DoctorDataTable;
use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Hospital;
use App\Models\ImagePresets;
use App\Models\Service;
use App\Models\Specialty;
use App\Traits\CommonTrait;
use App\Traits\ImageGenTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class DoctorController extends Controller
{
    use CommonTrait, ImageGenTrait;

    public $path = 'upload/doctors/thumbnail/';

    public $image_preset;

    public $image_preset_main;

    public function __construct()
    {
        $this->image_preset = ImagePresets::whereIn('id', [4, 12])->get();
        $this->image_preset_main = ImagePresets::find(14);
        if (! File::exists($this->path)) {
            File::makeDirectory($this->path, 0755, true, true);
        }
    }

    public function index(DoctorDataTable $dataTable)
    {
        return $this->executeWithNotification(
            function () use ($dataTable) {
                return $dataTable->render('backend.doctor.show_doctor');
            },
            '',
            'Failed to load doctors list.'
        );
    }

    /**
     * Show form to create a doctor.
     */
    public function create()
    {

        // Prepare any select options (e.g. hospitals, specialties, etc.) if needed
        return $this->executeWithNotification(
            function () {
                $hospitals = Hospital::pluck('name', 'id');
                $specialties = Specialty::pluck('name', 'id');
                $services = Service::pluck('name', 'id');

                // Example: $hospitals = Hospital::pluck('name', 'id');
                return view('backend.doctor.create_doctor', compact('hospitals', 'specialties', 'services'));
            },
            '',
            'Failed to load create doctor form.'
        );
    }

    /**
     * Store a new doctor.
     */
    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:doctors,email',
            'hospital_id' => 'required|numeric|exists:hospitals,id',
            'profile_image' => 'nullable|mimes:jpeg,jpg,png|max:4096',
            // ... other fields/validation as relevant
        ]);

        return $this->executeWithNotification(
            function () use ($request) {
                $data = $request->all();
                $data['slug'] = Str::slug($request->first_name.' '.$request->last_name);

                if ($request->hasFile('profile_image')) {
                   $data['profile_image']= $this->imageGenrator(
                        $request->file('profile_image'),
                        $this->image_preset_main,
                        $this->image_preset,
                        $this->path
                    );
                }
                unset($data['specialty_ids'], $data['service_ids']);
                $doctor = Doctor::create($data);
                $doctor->specialties()->sync(array_map('intval', $request->input('specialty_ids', [])));
                $doctor->services()->sync(array_map('intval', $request->input('service_ids', [])));
            },
            'Doctor Added Successfully',
            'Failed to add doctor.'
        );
    }

    /**
     * Show a doctor.
     */
    public function show(Doctor $doctor) {}

    /**
     * Show form to edit doctor.
     */
    public function edit(Doctor $doctor)
    {
        return $this->executeWithNotification(
            function () use ($doctor) {
                $hospitals = Hospital::pluck('name', 'id');
                $specialties = Specialty::pluck('name', 'id');
                $services = Service::pluck('name', 'id');

                // Example: $hospitals = Hospital::pluck('name', 'id');
                return view('backend.doctor.edit_doctor', compact('doctor', 'hospitals', 'specialties', 'services'));
            },
            '',
            'Failed to load edit doctor form.'
        );
    }

    /**
     * Update doctor.
     */
    public function update(Request $request, Doctor $doctor)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:doctors,email,'.$doctor->id,
            'hospital_id' => 'required|numeric|exists:hospitals,id',
            'profile_image' => 'nullable|mimes:jpeg,jpg,png|max:4096',
            // ... other fields/validation as relevant
        ]);

        return $this->executeWithNotification(
            function () use ($request, $doctor) {

                $data = $request->all();
                $data['slug'] = Str::slug($request->first_name.' '.$request->last_name);

                if ($request->hasFile('profile_image')) {

                    // Delete old images safely
                    if ($doctor->profile_image && file_exists(public_path($doctor->profile_image))) {
                        $img = pathinfo($doctor->profile_image);
                        $basename = $img['dirname'].'/'.$img['filename'];
                        $extension = $img['extension'];
                        foreach ($this->image_preset as $preset) {
                            $thumbPath = public_path("{$basename}_{$preset->name}.{$extension}");
                            if (file_exists($thumbPath)) {
                                @unlink($thumbPath);
                            }
                        }
                        @unlink(public_path($doctor->profile_image));
                    }
                    $data['profile_image'] = $this->imageGenrator(
                        $request->file('profile_image'),
                        $this->image_preset_main,
                        $this->image_preset,
                        $this->path
                    );
                }
                unset($data['specialty_ids'], $data['service_ids']);
                $doctor->specialties()->sync(array_map('intval', $request->input('specialty_ids', [])));
                $doctor->services()->sync(array_map('intval', $request->input('service_ids', [])));
                $data['featured'] = $request->boolean('featured');

                $doctor->meta()->updateOrCreate([
                    'metable_id' => $doctor->id,
                    'metable_type' => Doctor::class,
                ], [
                    'meta_title' => $request->meta_title ?? '',
                    'meta_description' => $request->meta_description ?? '',
                    'meta_keywords' => $request->meta_keywords ?? '',
                ]);
                $doctor->update($data);
            },
            'Doctor Updated Successfully',
            'Failed to update doctor.'
        );
    }
}
