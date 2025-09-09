<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Hospital;
use App\Models\Location;
use App\Models\Specialty;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class HospitalController extends Controller
{
    /**
     * Display a listing of hospitals.
     */
    public function index()
    {
        $hospitals = Hospital::latest()->get();

        return view('backend.hospital.show_hospital', compact('hospitals'));
    }

    /**
     * Show the form for creating a new hospital.
     */
    public function create()
    {
         $specialties = Specialty::where('category_id',0)->pluck('name', 'id');
         $facilities = Specialty::where('category_id', 1)->pluck('name', 'id');
         $locations = Location::pluck('name', 'id');
        return view('backend.hospital.create_hospital', compact('specialties', 'facilities', 'locations'));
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
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->name);

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('hospitals/logos', 'public');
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
        return view('backend.hospital.edit_hospital', compact('hospital', 'specialties', 'facilities', 'locations'));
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
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->name);

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('hospitals/logos', 'public');
        } else {
            $data['logo'] = $hospital->logo;
        }

        $hospital->update($data);

        return redirect()->route('hospitals.index')
            ->with('success', 'Hospital updated successfully.');
    }


}
