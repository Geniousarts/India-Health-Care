<x-dashboard-layout>
    @section('style')
        <link rel="stylesheet" href="{{ asset('backend/assets/src/plugins/src/font-icons/fontawesome/css/regular.css') }}">
        <link rel="stylesheet"
            href="{{ asset('backend/assets/src/plugins/src/font-icons/fontawesome/css/fontawesome.css') }}">

    @stop()
    @php
        $name = 'facility';
        $routeName = 'facility';
    @endphp
    @section('title', 'All' . Str::headline($name))
    <div class="seperator-header layout-top-spacing">
        <a href="{{ route($routeName . '.create') }}">
            <h4 class="">Add {{ Str::headline($name) }}</h4>
        </a>
    </div>
    <div class="page-content">
        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title fw-bold">All {{ Str::title($name) }}</h6>

                        <div class="table-responsive">
                            {{ $dataTable->table() }}
                            <div class="table-responsive">
                                {!! $dataTable->table() !!}
                                <button type="button" data-type="facility" class="btn btn-danger mt-2"
                                    onclick="deleteAllFunction('facility')">
                                    Delete All
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        @section('script')
            {!! $dataTable->scripts() !!}
            <x-scripts.common-table-actions :delete-route="route($name . '.delete')" :status-route="route($name . '.status')" />
        @stop
</x-dashboard-layout>
