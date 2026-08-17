<x-main-layout>
    @section('title', 'Add Work Experience - ' . $doctor->full_name)

    <div class="seperator-header layout-top-spacing">
        <a href="{{ route('doctors.work-experiences.index', $doctor) }}">
            <h4 class="">Show Work Experience</h4>
        </a>
    </div>

    <div class="page-content">
        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title fw-bold">Add Work Experience - {{ $doctor->full_name }}</h6>
                        <x-backend.backend_component.doctor-work-experience-form :$doctor :isEdit="false" />
                    </div>
                </div>
            </div>
        </div>
    </div>

    @section('script')
    @stop
</x-main-layout>