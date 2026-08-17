<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\WorkExperience;
use App\Traits\CommonTrait;
use Illuminate\Http\Request;

class DoctorWorkExperienceController extends Controller
{
    use CommonTrait;

    /**
     * Display a listing of the doctor's work experience records.
     */
    public function index(Doctor $doctor)
    {
        $experiences = $doctor->workExperiences()->orderByDesc('start_year')->get();

        return view('backend.doctor_work_experience.index', compact('doctor', 'experiences'));
    }

    /**
     * Show the form for creating a new work experience record.
     */
    public function create(Doctor $doctor)
    {
        return view('backend.doctor_work_experience.add', compact('doctor'));
    }

    /**
     * Store a newly created work experience record.
     */
    public function store(Request $request, Doctor $doctor)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'organization' => 'nullable|string|max:255',
            'start_year' => 'nullable|integer|min:1950|max:'.(date('Y') + 5),
            'end_year' => 'nullable|integer|min:1950|max:'.(date('Y') + 5),
            'description' => 'nullable|string',
        ]);

        $doctor->workExperiences()->create($validated + ['status' => $request->boolean('status')]);

        return redirect()->route('doctors.work-experiences.index', $doctor)->with([
            'message' => 'Work Experience Added Successfully',
            'alert-type' => 'success',
        ]);
    }

    /**
     * Show the form for editing the specified work experience record.
     */
    public function edit(Doctor $doctor, WorkExperience $workExperience)
    {
        abort_if($workExperience->doctor_id !== $doctor->id, 404);

        return view('backend.doctor_work_experience.edit', compact('doctor', 'workExperience'));
    }

    /**
     * Update the specified work experience record.
     */
    public function update(Request $request, Doctor $doctor, WorkExperience $workExperience)
    {
        abort_if($workExperience->doctor_id !== $doctor->id, 404);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'organization' => 'nullable|string|max:255',
            'start_year' => 'nullable|integer|min:1950|max:'.(date('Y') + 5),
            'end_year' => 'nullable|integer|min:1950|max:'.(date('Y') + 5),
            'description' => 'nullable|string',
        ]);

        $workExperience->update($validated + ['status' => $request->boolean('status')]);

        return redirect()->route('doctors.work-experiences.index', $doctor)->with([
            'message' => 'Work Experience Updated Successfully',
            'alert-type' => 'success',
        ]);
    }

    /**
     * Remove the specified work experience record.
     */
    public function destroy(Doctor $doctor, WorkExperience $workExperience)
    {
        abort_if($workExperience->doctor_id !== $doctor->id, 404);

        $workExperience->delete();

        return redirect()->route('doctors.work-experiences.index', $doctor)->with([
            'message' => 'Work Experience Deleted Successfully',
            'alert-type' => 'success',
        ]);
    }
}
