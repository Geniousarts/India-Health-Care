<?php

namespace App\View\Components\backend_component;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class HospitalForm extends Component
{
    public $hospital;

    public $isEdit;
    /**
     * Create a new component instance.
     */
    public function __construct($hospital = null, $isEdit = false)
    {
        $this->hospital = $hospital;
        $this->isEdit = $isEdit;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {

        return view('components.backend.backend_component.hospital-form');
    }
}
