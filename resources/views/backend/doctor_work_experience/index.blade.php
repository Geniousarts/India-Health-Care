<x-dashboard-layout>
    @section('title', 'Manage Work Experience - ' . $doctor->full_name)

    <div class="seperator-header layout-top-spacing">
        <a href="{{ route('doctors.edit', $doctor) }}">
            <h4 class="">Back to {{ $doctor->full_name }}</h4>
        </a>
    </div>

    <div class="page-content">
        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="card-title fw-bold mb-0">Work Experience - {{ $doctor->full_name }}</h6>
                            <a href="{{ route('doctors.work-experiences.create', $doctor) }}" class="btn btn-primary btn-sm">
                                <i data-feather="plus"></i> Add Work Experience
                            </a>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover table-bordered">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Job Title</th>
                                        <th>Organization</th>
                                        <th>Period</th>
                                        <th>Status</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($experiences as $experience)
                                        <tr class="work-experience-{{ $experience->id }}">
                                            <td>{{ $experience->id }}</td>
                                            <td>{{ $experience->title }}</td>
                                            <td>{{ $experience->organization }}</td>
                                            <td>{{ $experience->start_year }} - {{ $experience->end_year ?? 'Present' }}</td>
                                            <td>
                                                @php
                                                    $badge = $experience->status ? 'danger' : 'success';
                                                    $status = $experience->status ? 'Deactive' : 'Active';
                                                @endphp
                                                <button type="button"
                                                    onClick="statusFunction({{ $experience->id }}, 'work_experience')"
                                                    class="shadow-none badge badge-light-{{ $badge }} warning changestatus{{ $experience->id }} bs-tooltip"
                                                    data-toggle="tooltip" data-placement="top" title="Status">{{ $status }}</button>
                                            </td>
                                            <td class="text-center">
                                                <a href="{{ route('doctors.work-experiences.edit', [$doctor, $experience]) }}" class="action-btn btn-edit bs-tooltip me-2" data-toggle="tooltip" title="Edit">
                                                    <i data-feather="edit"></i>
                                                </a>
                                                <a href="javascript:void(0)"
                                                    onClick="deleteFunction({{ $experience->id }}, 'work_experience')"
                                                    class="action-btn btn-edit bs-tooltip delete{{ $experience->id }}"
                                                    data-toggle="tooltip" title="Delete">
                                                    <i data-feather="trash-2"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-muted py-4">
                                                No work experience records yet. <a href="{{ route('doctors.work-experiences.create', $doctor) }}">Add the first one</a>.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @section('script')
        <x-scripts.common-table-actions
            :delete-route="route('doctors.work-experiences.delete', $doctor)"
            :status-route="route('doctors.work-experiences.status', $doctor)"
        />
    @stop
</x-dashboard-layout>