<x-dashboard-layout>
    @php
        $name = 'doctors';
        $routeName = 'doctors';
        $specialties = \App\Models\Specialty::where('status', 0)->pluck('name', 'id');
    @endphp
      @section('title','All'. Str::headline($name))
    <div class="seperator-header layout-top-spacing">
        <a href="{{ route($routeName.'.create') }}">
            <h4 class="">Add {{ Str::headline($name) }}</h4>
        </a>
    </div>
    <div class="page-content">


        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title fw-bold">All Doctors</h6>
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <form method="GET" action="{{ route('doctors.index') }}">
                                    <x-form.input-label for="specialty" value="Filter by Specialty" />
                                    <x-form.select name="specialty" :options="$specialties" :selected="request('specialty')" placeholder="All Specialties" />
                                    <button type="submit" class="btn btn-sm btn-primary mt-1">Apply Filter</button>
                                    @if (request('specialty'))
                                        <a href="{{ route('doctors.index') }}" class="btn btn-sm btn-light mt-1">Clear</a>
                                    @endif
                                </form>
                            </div>
                        </div>
                         <div class="table-responsive">
                             {{ $dataTable->table() }}
                               <button type="button" data-type="doctor" class="btn btn-danger mt-2"
                                    onclick="deleteAllFunction('doctor')">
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
          <x-scripts.common-table-actions
          :delete-route="route($name . '.delete')"
        :status-route="route($name . '.status')"
    />
    @stop
</x-dashboard-layout>
