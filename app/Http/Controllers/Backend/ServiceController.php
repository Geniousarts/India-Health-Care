<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\ServiceDataTable;
use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Services;
use App\Traits\CommonTrait;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    use CommonTrait;

    /**
     * Display a listing of the resource.
     */
    public function index(ServiceDataTable $dataTable)
    {
        return $dataTable->render('backend.service.show_service');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.service.create_service');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        return $this->executeWithNotification(
            function () use ($request) {
                Service::create([
                    'name' => $request->name,
                    'text' => $request->text,
                ]);
            },
            'Service Added Successfully',
            'Failed to add service.'
        );

    }

    /**
     * Display the specified resource.
     */
    public function show(Services $services)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Services $services)
    {
        return view('backend.service.edit_service', compact('services'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Services $services)
    {
        $request->validate([
            'name' => 'required|max:255',
        ]);

        return $this->executeWithNotification(
            function () use ($request, $services) {
                $services->update([
                    'name' => $request->name,
                    'text' => $request->text,
                ]);
            },
            'Service Updated Successfully',
            'Failed to update service.'
        );
    }
}
