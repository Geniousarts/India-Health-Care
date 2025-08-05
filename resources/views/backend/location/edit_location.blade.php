<x-main-layout>
    @section('title', breadcrumb())
    <div class="seperator-header layout-top-spacing">
        <a href="{{ route('locations.index') }}">
            <h4 class="">Show Location</h4>
        </a>
    </div>
    <div class="page-content">

        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title fw-bold">Edit Location </h6>
                          {{-- resources/views/components/backend/backend_component/location-form.blade.php --}}
                        <x-backend.backend_component.location-form :$locationsList :$location :isEdit="true" />
                        </div>
                </div>
            </div>
        </div>

    </div>
    @section('script')

@stop
    </x-dashboard-layout>
