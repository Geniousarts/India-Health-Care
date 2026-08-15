<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\PageDataTable;
use App\Http\Controllers\Controller;
use App\Models\ImagePresets;
use App\Models\Menu;
use App\Models\Page;
use App\Traits\CommonTrait;
use App\Traits\ImageGenTrait;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public $path = 'upload/page/thumbnail/';

    public $image_preset;

    public $image_preset_main;

    use CommonTrait;
    use ImageGenTrait;

    public function __construct()
    {
        $this->image_preset = ImagePresets::whereIn('id', [4])->get();
        $this->image_preset_main = ImagePresets::find(14);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(PageDataTable $dataTable)
    {
        return $this->executeWithNotification(
            function () use ($dataTable) {
                return $dataTable->render('backend.pages.all_pages');
            },
            '', // No success message needed
            'Failed to load blog categories.'
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $menus = Menu::where('type', 0)->whereNotIn('id', function ($query) {
            $query->select('menu_id')
                ->from('pages');
        })->pluck('title', 'id');

        return view('backend.pages.add_pages', compact('menus'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|unique:pages|max:200',
        ]);
        if ($request->file('image') != null) {
            $image = $request->file('image');
            $save_url = $this->imageGenrator($image, $this->image_preset_main, $this->image_preset, $this->path);
        } else {
            $save_url = '';
        }
        try {

            Page::insert([
                'menu_id' => $request->menu_id,
                'name' => $request->name,
                'link' => $request->link,
                'small_text' => $request->small_text,
                'image' => $save_url,
                'text' => $request->text,
                'status' => 0,
            ]);
            $notification = [
                'message' => 'Page Added Successfully',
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
     * Display the specified resource.
     */
    public function show(Page $page)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Page $page)
    {
        $menus = Menu::where('type', 0)
            ->where(function ($query) use ($page) {
                $query->whereNotIn('id', function ($subQuery) {
                    $subQuery->select('menu_id')
                        ->from('pages');
                })
                    ->orWhere('id', $page->menu_id);
            })
            ->pluck('title', 'id');

        return view('backend.pages.edit_pages', compact('page', 'menus'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Page $page)
    {
        $validated = $request->validate([
            'name' => 'required|max:200',
        ]);
        if ($request->file('image') != null) {
            if (file_exists($page->image)) {
                $img = explode('.', $page->image);
                $small_img = $img[0].'_'.$this->image_preset[0]->name.'.'.$img[1];
                unlink($small_img);
                unlink($page->image);
            }
            $image = $request->file('image');
            $save_url = $this->imageGenrator($image, $this->image_preset_main, $this->image_preset, $this->path);
        } else {
            if ($page->image != '') {
                $save_url = $page->image;
            } else {
                $save_url = '';
            }
        }
        try {
            $updated = $page->update([
                'menu_id' => $request->menu_id,
                'name' => $request->name,
                'link' => $request->link,
                'small_text' => $request->small_text,
                'image' => $save_url,
                'text' => $request->text,
            ]);
            if ($updated) {
                $notification = [
                    'message' => 'Page Updated Successfully',
                    'alert-type' => 'success',
                ];
            } else {
                $notification = [
                    'message' => 'Failed to Update Page',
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
}
