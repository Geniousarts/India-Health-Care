<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\SpecialtyDataTable;
use App\Http\Controllers\Controller;
use App\Models\Specialty;
use App\Traits\CommonTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SpecialtyController extends Controller
{
    use CommonTrait;

    /**
     * List all specialties.
     */
    public function index(SpecialtyDataTable $dataTable)
    {
        return $this->executeWithNotification(
            function () use ($dataTable) {
                return $dataTable->render('backend.specialty.all_specialty');
            },
            '', // No success message needed
            'Failed to load specialties.'
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.specialty.create_specialty');
    }

    /**
     * Store a newly created resource.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        return $this->executeWithNotification(
            function () use ($request) {
                Specialty::create([
                    'category_id' => $request->category_id,
                    'name' => $request->name,
                    'slug' => Str::slug($request->name),
                    'icon' => $request->icon,
                    'color' => $request->color,
                    'bg_color' => $request->bg_color,
                    'text' => $request->text,
                ]);
            },
            'Specialty Added Successfully',
            'Failed to add specialty.'
        );
    }

    /**
     * Show the form for editing.
     */
    public function edit(Specialty $specialty)
    {

        return view('backend.specialty.edit_specialty', compact('specialty'));
    }

    /**
     * Update the resource in storage.
     */
    public function update(Request $request, Specialty $specialty)
    {
        $request->validate([
            'name' => 'required|unique:specialties,name,'.$specialty->id.'|max:255',
        ]);

        return $this->executeWithNotification(
            function () use ($request, $specialty) {
                $specialty->update([
                    'category_id' => $request->category_id,
                    'name' => $request->name,
                    'slug' => Str::slug($request->name),
                    'icon' => $request->icon,
                    'color' => $request->color,
                    'bg_color' => $request->bg_color,
                    'text' => $request->text,
                ]);
                $specialty->meta()->updateOrCreate([], [
                    'meta_title' => $request->meta_title ?? '',
                    'meta_description' => $request->meta_description ?? '',
                    'meta_keywords' => $request->meta_keywords ?? '',
                ]);
            },
            'Specialty Updated Successfully',
            'Failed to update specialty.'
        );
    }
}
