<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\BranchDataTable;
use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Hospital;
use App\Models\ImagePresets;
use App\Traits\CommonTrait;
use App\Traits\ImageGenTrait;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;

class BranchController extends Controller
{
    use CommonTrait, ImageGenTrait;

    public $path = 'upload/branch/thumbnail/';

    public $image_preset;

    public $image_preset_main;

    /**
     * Display a listing of hospitals.
     */
    public function __construct()
    {
        $this->image_preset = ImagePresets::whereIn('id', [4, 12])->get();
        $this->image_preset_main = ImagePresets::find(14);

        if (!File::exists(public_path($this->path))) {
            File::makeDirectory(public_path($this->path), 0755, true, true);
        }
    }

    /**
     * Display a listing of the resource.
     */
    public function index(BranchDataTable $dataTable)
    {

        return $dataTable->render('backend.branch.all_branch');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $hospitals = Hospital::where('status', 0)->pluck('name', 'id');
        return view('backend.branch.add_branch', compact('hospitals'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:100',
            'image'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'address'      => 'nullable|string',
            'hospital_id'  => 'nullable|exists:hospitals,id',
        ]);
        $save_url = null;
        if ($request->hasFile('image')) {
            $save_url = $this->imageGenrator(
                $request->file('image'),
                $this->image_preset_main,
                $this->image_preset,
                $this->path
            );
        }
        Branch::create([
            'name' => $request->name,
            'image' => $save_url,
            'address' => $request->address,
            'hospital_id' => $request->hospital_id,
        ]);

        $notification = [
            'message' => 'Branch Added Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Branch $branch)
    {
        $hospitals = Hospital::where('status', 0)->pluck('name', 'id');
        return view('backend.branch.edit_branch', compact('branch', 'hospitals'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Branch $branch)
    {

        $validated = $request->validate([
            'name'         => 'required|string|max:100',
            'image'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'address'      => 'nullable|string',
            'hospital_id'  => 'nullable|exists:hospitals,id',
        ]);
        $save_url = null;
        if ($request->hasFile('image')) {
            $save_url = $this->imageGenrator(
                $request->file('image'),
                $this->image_preset_main,
                $this->image_preset,
                $this->path
            );
        }
        $branch->update([
            'name' => $request->name,
            'image' => $save_url,
            'address' => $request->address,
            'hospital_id' => $request->hospital_id,
        ]);

        $notification = [
            'message' => 'Branch Updated Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Branch $branch)
    {
        $branch->delete();

        $notification = [
            'message' => 'Branch Deleted Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }
}
