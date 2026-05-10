<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\FacilityDataTable;
use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Traits\CommonTrait;
use Illuminate\Http\Request;

class FacilityController extends Controller
{
    use CommonTrait;

    /**
     * Display a listing of the resource.
     */
    public function index(FacilityDataTable $dataTable)
    {

        return $this->executeWithNotification(
            function () use ($dataTable) {
                return $dataTable->render('backend.facility.all_facility');
            },
            '', // No success message on index page
            'Failed to retrieve facilities.'
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.facility.add_facility');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
        ]);

        Facility::create([
            'name' => $request->name,
            'icon' => $request->icon,
            'description' => $request->description,
        ]);

        $notification = [
            'message' => 'Facility Added Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Facility $facility)
    {
        return view('backend.facility.edit_facility', compact('facility'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Facility $facility)
    {
        $facility->update([
            'name' => $request->name,
             'icon' => $request->icon,
            'description' => $request->description,
        ]);

        $notification = [
            'message' => 'Facility Updated Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Facility $facility)
    {
        $facility->delete();

        $notification = [
            'message' => 'Facility Deleted Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }
}
