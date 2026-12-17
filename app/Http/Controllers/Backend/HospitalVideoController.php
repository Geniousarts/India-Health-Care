<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Hospital;
use App\Models\Video;
use App\Traits\CommonTrait;
use Illuminate\Http\Request;

class HospitalVideoController extends Controller
{
    use CommonTrait;

    /**
     * Display a listing of the hospital's videos.
     */
    public function index(Hospital $hospital)
    {
        $videos = $hospital->videos()->orderByDesc('id')->get();

        return view('backend.hospital_video.index', compact('hospital', 'videos'));
    }

    /**
     * Show the form for creating a new video.
     */
    public function create(Hospital $hospital)
    {
        return view('backend.hospital_video.add', compact('hospital'));
    }

    /**
     * Store a newly created video.
     */
    public function store(Request $request, Hospital $hospital)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:100',
            'url' => 'required|url',
        ]);

        $hospital->videos()->create($validated + ['type' => 'hospital', 'status' => $request->boolean('status')]);

        return redirect()->route('hospitals.videos.index', $hospital)->with([
            'message' => 'Video Added Successfully',
            'alert-type' => 'success',
        ]);
    }

    /**
     * Show the form for editing the specified video.
     */
    public function edit(Hospital $hospital, Video $video)
    {
        abort_if($video->type !== 'hospital' || $video->type_id !== $hospital->id, 404);

        return view('backend.hospital_video.edit', compact('hospital', 'video'));
    }

    /**
     * Update the specified video.
     */
    public function update(Request $request, Hospital $hospital, Video $video)
    {
        abort_if($video->type !== 'hospital' || $video->type_id !== $hospital->id, 404);

        $validated = $request->validate([
            'title' => 'required|string|max:100',
            'url' => 'required|url',
        ]);

        $video->update($validated + ['type' => 'hospital', 'status' => $request->boolean('status')]);

        return redirect()->route('hospitals.videos.index', $hospital)->with([
            'message' => 'Video Updated Successfully',
            'alert-type' => 'success',
        ]);
    }

    /**
     * Remove the specified video.
     */
    public function destroy(Hospital $hospital, Video $video)
    {
        abort_if($video->type !== 'hospital' || $video->type_id !== $hospital->id, 404);

        $video->delete();

        return redirect()->route('hospitals.videos.index', $hospital)->with([
            'message' => 'Video Deleted Successfully',
            'alert-type' => 'success',
        ]);
    }
}
