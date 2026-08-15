<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Video;
use App\Traits\CommonTrait;
use Illuminate\Http\Request;

class DoctorVideoController extends Controller
{
    use CommonTrait;

    /**
     * Display a listing of the doctor's videos.
     */
    public function index(Doctor $doctor)
    {
        $videos = $doctor->videos()->orderByDesc('id')->get();

        return view('backend.doctor_video.index', compact('doctor', 'videos'));
    }

    /**
     * Show the form for creating a new video.
     */
    public function create(Doctor $doctor)
    {
        return view('backend.doctor_video.add', compact('doctor'));
    }

    /**
     * Store a newly created video.
     */
    public function store(Request $request, Doctor $doctor)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:100',
            'url' => 'required|url',
        ]);

        $doctor->videos()->create($validated + ['type' => 'doctor', 'status' => $request->boolean('status')]);

        return redirect()->route('doctors.videos.index', $doctor)->with([
            'message' => 'Video Added Successfully',
            'alert-type' => 'success',
        ]);
    }

    /**
     * Show the form for editing the specified video.
     */
    public function edit(Doctor $doctor, Video $video)
    {
        abort_if($video->type !== 'doctor' || $video->type_id !== $doctor->id, 404);

        return view('backend.doctor_video.edit', compact('doctor', 'video'));
    }

    /**
     * Update the specified video.
     */
    public function update(Request $request, Doctor $doctor, Video $video)
    {
        abort_if($video->type !== 'doctor' || $video->type_id !== $doctor->id, 404);

        $validated = $request->validate([
            'title' => 'required|string|max:100',
            'url' => 'required|url',
        ]);

        $video->update($validated + ['type' => 'doctor', 'status' => $request->boolean('status')]);

        return redirect()->route('doctors.videos.index', $doctor)->with([
            'message' => 'Video Updated Successfully',
            'alert-type' => 'success',
        ]);
    }

    /**
     * Remove the specified video.
     */
    public function destroy(Doctor $doctor, Video $video)
    {
        abort_if($video->type !== 'doctor' || $video->type_id !== $doctor->id, 404);

        $video->delete();

        return redirect()->route('doctors.videos.index', $doctor)->with([
            'message' => 'Video Deleted Successfully',
            'alert-type' => 'success',
        ]);
    }
}
