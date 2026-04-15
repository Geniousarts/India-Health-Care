<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\LocationDataTable;
use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Traits\CommonTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LocationController extends Controller
{
    use CommonTrait;

    /**
     * Reusable try-catch wrapper for controller actions
     */
    public function index(LocationDataTable $dataTable)
    {
        return $this->executeWithNotification(
            function () use ($dataTable) {

                return $dataTable->render('backend.location.show_location');
            },
            '', // No success message on index page
            'Failed to retrieve locations.'
        );
    }

    public function create()
    {
        return $this->executeWithNotification(
            function () {
                $locationsList = Location::pluck('name', 'id');

                return view('backend.location.create_location', compact('locationsList'));
            },
            '', // No success message on GET
            'Failed to load locations list.'
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:locations,id',
        ]);

        return $this->executeWithNotification(
            function () use ($request) {
                Location::create([
                    'name' => $request->name,
                    'slug' => Str::slug($request->name),
                    'parent_id' => $request->parent_id,
                    'text' => $request->text,
                ]);
            },
            'Location Added Successfully',
            'Failed to add location.'
        );
    }

    public function show(Location $location)
    {
        // Not implemented
    }

    public function edit(Location $location)
    {
        return $this->executeWithNotification(
            function () use ($location) {
                $locationsList = Location::pluck('name', 'id');

                return view('backend.location.edit_location', compact('location', 'locationsList'));
            },
            '', // No success message for GET
            'Failed to load locations list for edit.'
        );
    }

    public function update(Request $request, Location $location)
    {
        $request->validate([
            'name' => 'required|unique:locations,name,'.$location->id.'|max:255',
        ]);

        return $this->executeWithNotification(
            function () use ($request, $location) {
                $location->update([
                    'name' => $request->name,
                    'slug' => Str::slug($request->name),
                    'parent_id' => $request->parent_id,
                    'text' => $request->text,
                ]);
            },
            'Location Updated Successfully',
            'Failed to update location.'
        );
    }
}
