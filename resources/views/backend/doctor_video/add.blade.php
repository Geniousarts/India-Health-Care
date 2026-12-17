<x-main-layout>
    @section('title', 'Add Video - ' . $doctor->full_name)

    <div class="seperator-header layout-top-spacing">
        <a href="{{ route('doctors.videos.index', $doctor) }}">
            <h4 class="">Show Videos</h4>
        </a>
    </div>

    <div class="page-content">
        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title fw-bold">Add Video - {{ $doctor->full_name }}</h6>
                        <x-backend.backend_component.doctor-video-form :$doctor :isEdit="false" />
                    </div>
                </div>
            </div>
        </div>
    </div>

    @section('script')
    @stop
</x-main-layout>