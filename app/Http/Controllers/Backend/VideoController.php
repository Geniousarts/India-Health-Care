<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\VideoDataTable;
use App\Http\Controllers\Controller;
use App\Models\Hospital;
use App\Models\Video;
use App\Traits\CommonTrait;
use Illuminate\Http\Request;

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

        return view('backend.video.add_video', compact('hospitals'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'url' => 'required',
            'type_id' => 'required|integer',
        ]);

        Video::create([
            'title' => $request->title,
            'url' => $request->url,
            'type' => 'hospital',
            'type_id' => $request->type_id,
        ]);

        return redirect()->back()->with([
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

        return view('backend.video.edit_video', compact('video', 'hospitals'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Video $video)
    {

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'url' => 'required|url',
            'type_id' => 'required|integer',
        ]);
        $video->update([
            'title' => $request->title,
            'url' => $request->url,
            'type' => 'hospital',
            'type_id' => $request->type_id,
        ]);

        $notification = [
            'message' => 'Video Updated Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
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
}
