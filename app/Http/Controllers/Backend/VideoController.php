<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\VideoDataTable;
use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Hospital;
use App\Models\Video;
use App\Traits\CommonTrait;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VideoController extends Controller
{
    use CommonTrait;

    /**
     * Display a listing of the resource.
     */
    public function index(VideoDataTable $dataTable)
    {
        $data = Video::get();

        return $dataTable->render('backend.video.all_video');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $hospitals = Hospital::where('status', 0)->pluck('name', 'id');
        $doctors = Doctor::where('status', 0)->get()->pluck('full_name', 'id');

        return view('backend.video.add_video', compact('hospitals', 'doctors'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate($this->videoRules($request));

        Video::create($validated);

        return redirect()->route('videos.index')->with([
            'message' => 'Video Added Successfully',
            'alert-type' => 'success',
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Video $video)
    {
        $hospitals = Hospital::where('status', 0)->pluck('name', 'id');
        $doctors = Doctor::where('status', 0)->get()->pluck('full_name', 'id');

        return view('backend.video.edit_video', compact('video', 'hospitals', 'doctors'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Video $video)
    {
        $validated = $request->validate($this->videoRules($request));

        $video->update($validated);

        return redirect()->route('videos.index')->with([
            'message' => 'Video Updated Successfully',
            'alert-type' => 'success',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Video $video)
    {
        $video->delete();

        $notification = [
            'message' => 'Video Deleted Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }

    private function videoRules(Request $request): array
    {
        return [
            'title' => 'required|string|max:255',
            'url' => 'required|url',
            'type' => ['required', Rule::in(['doctor', 'hospital'])],
            'type_id' => ['required', 'integer', Rule::exists($request->type === 'doctor' ? 'doctors' : 'hospitals', 'id')],
        ];
    }
}
