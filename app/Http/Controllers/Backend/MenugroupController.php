<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\MenugroupDataTable;
use App\Http\Controllers\Controller;
use App\Models\Menugroup;
use App\Traits\CommonTrait;
use Illuminate\Http\Request;

class MenugroupController extends Controller
{
    use CommonTrait;

    /**
     * Display a listing of the resource.
     */
    public function index(MenugroupDataTable $dataTable)
    {
        $data = Menugroup::get();

        return $dataTable->render('backend.menugroup.all_menugroup');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.menugroup.add_menugroup');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
        ]);

        Menugroup::create([
            'name' => $request->name,
        ]);

        $notification = [
            'message' => 'Menugroup Added Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Menugroup $menugroup)
    {
        return view('backend.menugroup.edit_menugroup', compact('menugroup'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Menugroup $menugroup)
    {
        $menugroup->update([
            'name' => $request->name,
        ]);

        $notification = [
            'message' => 'Menugroup Updated Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Menugroup $menugroup)
    {
        $menugroup->delete();

        $notification = [
            'message' => 'Menugroup Deleted Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }
}
