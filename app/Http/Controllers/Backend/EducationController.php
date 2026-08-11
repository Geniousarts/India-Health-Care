<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\EducationDataTable;
use App\Http\Controllers\Controller;
use App\Models\Education;
use App\Traits\CommonTrait;
use Illuminate\Http\Request;

class EducationController extends Controller
{
    use CommonTrait;

    /**
     * Display a listing of the resource.
     */
    public function index(EducationDataTable $dataTable)
    {

        return $this->executeWithNotification(
            function () use ($dataTable) {
                return $dataTable->render('backend.education.all_education');
            },
            '', // No success message on index page
            'Failed to retrieve education.'
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.education.add_education');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
        ]);

        Education::create([
            'name' => $request->name,
            'text' => $request->text,
        ]);

        $notification = [
            'message' => 'Education Added Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Education $education)
    {
        return view('backend.education.edit_education', compact('Education'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Education $education)
    {
        $validated = $request->validate([
            'name' => 'required',
        ]);
        $education->update([
            'name' => $request->name,
            'text' => $request->text,
        ]);

        $notification = [
            'message' => 'Education Updated Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Education $education)
    {
        $education->delete();

        $notification = [
            'message' => 'Education Deleted Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }
}
