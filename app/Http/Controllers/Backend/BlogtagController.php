<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Blogtag;
use Illuminate\Http\Request;

class BlogtagController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tags = Blogtag::latest()->get(['id', 'tag_name', 'tag_slug']);

        return view(
            'backend.blog_tag.all_tag',
            compact('tags')
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.blog_tag.add_tag');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tag_name' => 'required|unique:Blogtags|max:200',
        ]);

        Blogtag::insert([
            'tag_name' => $request->tag_name,
            'tag_slug' => strtolower(str_replace(' ', '-', $request->tag_name)),
        ]);

        $notification = [
            'message' => 'Tag Added Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }

    /**
     * Display the specified resource.
     */
    public function show(Blogtag $blogtag)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Blogtag $tag)
    {

        return view('backend.blog_tag.edit_tag', compact('tag'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Blogtag $tag)
    {
        $validated = $request->validate([
            'tag_name' => 'required|max:200',
        ]);

        $tag->update([
            'tag_name' => $request->tag_name,
            'tag_slug' => strtolower(str_replace(' ', '-', $request->tag_name)),

        ]);
        $notification = [
            'message' => 'tag Updated Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(Request $request)
    {
        if (is_array($request->id)) {
            $blogtag = Blogtag::whereIn('id', $request->id);
        } else {
            $blogtag = Blogtag::find($request->id);
        }

        $blogtag->delete();
        $notification = [
            'message' => 'Tag Deleted successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }
}
