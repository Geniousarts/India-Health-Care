<?php

namespace App\View\Components\backend_component;

use Illuminate\View\Component;

class HospitalForm extends Component
{
    public $specialties;

    public $facilities;

    public $locations;

    public $hospital;

    public $doctors;

    public $isEdit;

    public function __construct($specialties = [], $facilities = [], $locations = [], $doctors = [], $hospital = null, $isEdit = false)
    {
        $this->specialties = $specialties;
        $this->facilities = $facilities;
        $this->locations = $locations;
        $this->hospital = $hospital;
        $this->doctors = $doctors;
        $this->isEdit = $isEdit;
    }

    public function render()
    {
        return view('components.backend.backend_component.hospital-form');
    }
}
