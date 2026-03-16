<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\HospitalDataTable;
use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Hospital;
use App\Models\ImagePresets;
use App\Models\Location;
use App\Models\Specialty;
use App\Traits\CommonTrait;
use App\Traits\ImageGenTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class HospitalController extends Controller
{
     use CommonTrait, ImageGenTrait;
     public $path = 'upload/hospital/thumbnail/';

    public $image_preset;

    public $image_preset_main;
    /**
     * Display a listing of hospitals.
     */
     public function __construct()
    {
        $this->image_preset = ImagePresets::whereIn('id', [4, 12])->get();
        $this->image_preset_main = ImagePresets::find(14);
    }


    public function index(HospitalDataTable $dataTable)
    {
        return $dataTable->render('backend.hospital.index');
    }
    /**
     * Show the form for creating a new hospital.
     */
    public function create()
    {
         $specialties = Specialty::where('category_id',0)->pluck('name', 'id');
         $facilities = Specialty::where('category_id', 1)->pluck('name', 'id');
         $locations = Location::pluck('name', 'id');
        $doctors = Doctor::select('id', DB::raw("CONCAT(first_name, ' ', COALESCE(middle_name, ''), ' ', last_name) AS name"))
    ->pluck('name', 'id');
        return view('backend.hospital.create_hospital', compact('specialties', 'facilities', 'locations','doctors'));
    }

    /**
     * Store a newly created hospital.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'              => 'required|string|max:255',
            'phone'             => 'nullable|string|max:20',
            'email'             => 'nullable|email|max:255',
            'address'           => 'nullable|string|max:255',
            'year_established'  => 'nullable|digits:4|integer',
            'number_of_beds'    => 'nullable|integer',
            'rating'            => 'nullable|numeric|min:0|max:5',
            'logo'              => 'nullable|mimes:jpeg,jpg,png|max:4096',
            'image'              => 'nullable|mimes:jpeg,jpg,png|max:4096',
            'small_image'              => 'nullable|mimes:jpeg,jpg,png|max:4096',
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->name);

        if ($request->hasFile('image')) {
           $data['image']  = $this->imageGenrator(
                    $request->file('image'),
                    $this->image_preset_main,
                    $this->image_preset,
                    $this->path
                );
        }
        if ($request->hasFile('small_image')) {
           $data['small_image']  = $this->imageGenrator(
                    $request->file('small_image'),
                    $this->image_preset_main,
                    [],
                    $this->path
                );
        }
        if ($request->hasFile('logo')) {
           $data['logo']  = $this->imageGenrator(
                    $request->file('logo'),
                    $this->image_preset_main,
                    [],
                    $this->path
                );
        }

        Hospital::create($data);

        return redirect()->route('hospitals.index')
            ->with('success', 'Hospital created successfully.');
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
         $specialties = Specialty::where('category_id',0)->pluck('name', 'id');
         $facilities = Specialty::where('category_id', 1)->pluck('name', 'id');
         $locations = Location::pluck('name', 'id');
         $doctors = Doctor::select('id', DB::raw("CONCAT(first_name, ' ', COALESCE(middle_name, ''), ' ', last_name) AS name"))
    ->pluck('name', 'id');
        return view('backend.hospital.edit_hospital', compact('hospital', 'specialties', 'facilities', 'locations','doctors'));
    }

    /**
     * Update a hospital.
     */
    public function update(Request $request, Hospital $hospital)
    {
        $request->validate([
            'name'              => 'required|string|max:255',
            'phone'             => 'nullable|string|max:20',
            'email'             => 'nullable|email|max:255',
            'address'           => 'nullable|string|max:255',
            'year_established'  => 'nullable|digits:4|integer',
            'number_of_beds'    => 'nullable|integer',
            'rating'            => 'nullable|numeric|min:0|max:5',
            'logo'              => 'nullable|mimes:jpeg,jpg,png|max:4096',
            'image'             => 'nullable|mimes:jpeg,jpg,png|max:4096',
            'small_image'       => 'nullable|mimes:jpeg,jpg,png|max:4096',
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->name);

         if ($request->hasFile('image')) {
           $data['image']  = $this->imageGenrator(
                    $request->file('image'),
                    $this->image_preset_main,
                    $this->image_preset,
                    $this->path
                );
        }
        if ($request->hasFile('small_image')) {
           $data['small_image']  = $this->imageGenrator(
                    $request->file('small_image'),
                    $this->image_preset_main,
                    [],
                    $this->path
                );
        }
        if ($request->hasFile('logo')) {
           $data['logo']  = $this->imageGenrator(
                    $request->file('logo'),
                    $this->image_preset_main,
                    [],
                    $this->path
                );
        }

        $hospital->update($data);

        return redirect()->route('hospitals.index')
            ->with('success', 'Hospital updated successfully.');
    }


}
