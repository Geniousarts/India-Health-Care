<x-main-layout>
    @section('title', 'Edit Education - ' . $doctor->full_name)

    <div class="seperator-header layout-top-spacing">
        <a href="{{ route('doctors.educations.index', $doctor) }}">
            <h4 class="">Show Education</h4>
        </a>
    </div>

    <div class="page-content">
        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title fw-bold">Edit Education - {{ $doctor->full_name }}</h6>
                        <x-backend.backend_component.doctor-education-form :$doctor :$education :isEdit="true" />
                    </div>
                </div>
            </div>
        </div>
    </div>

    @section('script')
    @stop
</x-main-layout>