<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Education;
use App\Traits\CommonTrait;
use Illuminate\Http\Request;

class DoctorEducationController extends Controller
{
    use CommonTrait;

    /**
     * Display a listing of the doctor's education records.
     */
    public function index(Doctor $doctor)
    {
        $educations = $doctor->educations()->orderByDesc('year_completed')->get();

        return view('backend.doctor_education.index', compact('doctor', 'educations'));
    }

    /**
     * Show the form for creating a new education record.
     */
    public function create(Doctor $doctor)
    {
        return view('backend.doctor_education.add', compact('doctor'));
    }

    /**
     * Store a newly created education record.
     */
    public function store(Request $request, Doctor $doctor)
    {
        $validated = $request->validate([
            'degree' => 'required|string|max:255',
            'institution' => 'nullable|string|max:255',
            'field_of_study' => 'nullable|string|max:255',
            'year_completed' => 'nullable|integer|min:1900|max:'.(date('Y') + 5),
            'text' => 'nullable|string',
        ]);

        $doctor->educations()->create($validated + ['status' => $request->boolean('status')]);

        return redirect()->route('doctors.educations.index', $doctor)->with([
            'message' => 'Education Added Successfully',
            'alert-type' => 'success',
        ]);
    }

    /**
     * Show the form for editing the specified education record.
     */
    public function edit(Doctor $doctor, Education $education)
    {
        abort_if($education->doctor_id !== $doctor->id, 404);

        return view('backend.doctor_education.edit', compact('doctor', 'education'));
    }

    /**
     * Update the specified education record.
     */
    public function update(Request $request, Doctor $doctor, Education $education)
    {
        abort_if($education->doctor_id !== $doctor->id, 404);

        $validated = $request->validate([
            'degree' => 'required|string|max:255',
            'institution' => 'nullable|string|max:255',
            'field_of_study' => 'nullable|string|max:255',
            'year_completed' => 'nullable|integer|min:1900|max:'.(date('Y') + 5),
            'text' => 'nullable|string',
        ]);

        $education->update($validated + ['status' => $request->boolean('status')]);

        return redirect()->route('doctors.educations.index', $doctor)->with([
            'message' => 'Education Updated Successfully',
            'alert-type' => 'success',
        ]);
    }

    /**
     * Remove the specified education record.
     */
    public function destroy(Doctor $doctor, Education $education)
    {
        abort_if($education->doctor_id !== $doctor->id, 404);

        $education->delete();

        return redirect()->route('doctors.educations.index', $doctor)->with([
            'message' => 'Education Deleted Successfully',
            'alert-type' => 'success',
        ]);
    }
}
