<x-dashboard-layout>
    @php
        $name = 'locations';
        $routeName = 'locations';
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
                        <h6 class="card-title fw-bold">All Location</h6>

                        <div class="table-responsive">
                            {{ $dataTable->table() }}
                             <button type="button" data-type="location" class="btn btn-danger mt-2"
                                    onclick="deleteAllFunction('location')">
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
