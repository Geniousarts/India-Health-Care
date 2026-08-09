<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\MenuDataTable;
use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Menugroup;
use App\Traits\CommonTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MenuController extends Controller
{
    use CommonTrait;

    /**
     * Display a listing of the resource.
     */
    public function index(MenuDataTable $dataTable)
    {
        $data = Menu::get();

        return $dataTable->render('backend.menu.all_menu');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $type = ['Page', 'Url', 'External Page', 'Category'];
        $menugroup = Menugroup::pluck('title', 'id');
        $menus = Menu::pluck('title', 'id');

        return view('backend.menu.add_menu', compact('menus', 'type', 'menugroup'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
        ]);
        try {
            Menu::insert([
                'parent_id' => ($request->parent_id != null) ? $request->parent_id : 0,
                'title' => $request->title,
                'url' => Str::slug($request->title),
                'type' => $request->type,
                'position' => count(Menu::all()) + 1,
                'group_id' => $request->group_id,

            ]);
            $notification = [
                'message' => 'Menu Added Successfully',
                'alert-type' => 'success',
            ];
        } catch (\Exception $e) {
            $notification = [
                'message' => 'Error occurred: '.$e->getMessage(),
                'alert-type' => 'error',
            ];
        }

        return redirect()->back()->with($notification);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Menu $menu)
    {
        $type = ['Page', 'Url', 'External Page', 'Category'];
        $menugroup = Menugroup::pluck('title', 'id');
        $menus = Menu::pluck('title', 'id');
        return view('backend.menu.edit_menu', compact('menu', 'menus', 'type', 'menugroup'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'title' => 'required|unique:menus,title,'.$menu->id,
        ]);

        try {
            $update = $menu->update([
                'parent_id' => ($request->parent_id != null) ? $request->parent_id : 0,
                'title' => $request->title,
                'url' => $request->url,
                'type' => $request->type,
                'position' => $request->position,
                'group_id' => $request->group_id,

            ]);
               $menu->meta()->updateOrCreate([
                    'metable_id' => $menu->id,
                    'metable_type' => Menu::class,
                ], [
                    'meta_title' => $request->meta_title ?? '',
                    'meta_description' => $request->meta_description ?? '',
                    'meta_keywords' => $request->meta_keywords ?? '',
                ]);
            if ($update) {
                $notification = [
                    'message' => 'Menu Updated Successfully',
                    'alert-type' => 'success',
                ];
            } else {
                $notification = [
                    'message' => 'Failed to Update Menu',
                    'alert-type' => 'error',
                ];
            }
        } catch (\Exception $e) {
            $notification = [
                'message' => 'Error occurred: '.$e->getMessage(),
                'alert-type' => 'error',
            ];
        }

        return redirect()->back()->with($notification);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Menu $menu)
    {
        $menu->delete();

        $notification = [
            'message' => 'Menu Deleted Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }
}
