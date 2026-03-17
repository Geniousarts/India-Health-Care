<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\ModuleDataTable;
use App\Http\Controllers\Controller;
use App\Models\Module;
use App\Traits\CommonTrait;
use Illuminate\Http\Request;

class ModuleController extends Controller
{
    use CommonTrait;

    /**
     * Display a listing of the resource.
     */
    public function index(ModuleDataTable $dataTable)
    {
        $data = Module::get();

        return $dataTable->render('backend.module.all_module');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.module.add_module');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
        ]);

        Module::create([
            'name' => $request->name,
        ]);

        $notification = [
            'message' => 'Module Added Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Module $module)
    {
        return view('backend.module.edit_module', compact('module'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Module $module)
    {
        $module->update([
            'name' => $request->name,
        ]);

        $notification = [
            'message' => 'Module Updated Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Module $module)
    {
        $module->delete();

        $notification = [
            'message' => 'Module Deleted Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }
}
