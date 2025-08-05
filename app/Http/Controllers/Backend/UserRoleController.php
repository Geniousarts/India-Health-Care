<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use App\Traits\CommonTrait;

class UserRoleController extends Controller
{
    use CommonTrait;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $roles = Role::all();
        return view('backend.other.roles.all_roles', compact('roles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.other.roles.add_roles');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:roles|max:100',
        ]);

        return $this->executeWithNotification(
            function () use ($request) {
                Role::create(['name' => $request->name]);
            },
            'Role Created Successfully',
            'Failed to create role.',
            false
        ) ?? redirect()->route('roles.index'); // ensure redirect if null
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $role = Role::findOrFail($id);
        return view('backend.other.roles.edit_roles', compact('role'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|max:100|unique:roles,name,' . $id,
        ]);

        return $this->executeWithNotification(
            function () use ($request, $id) {
                Role::findOrFail($id)->update(['name' => $request->name]);
            },
            'Role Updated Successfully',
            'Failed to update role.',
            false
        ) ?? redirect()->route('roles.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(Request $request)
    {
        return $this->executeWithNotification(
            function () use ($request) {
                Role::findOrFail($request->id)->delete();
            },
            'Role Deleted Successfully',
            'Failed to delete role.'
        );
    }


}

