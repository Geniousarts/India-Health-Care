<x-dashboard-layout>
    @section('title', 'Manage Education - ' . $doctor->full_name)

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
                            <h6 class="card-title fw-bold mb-0">Education - {{ $doctor->full_name }}</h6>
                            <a href="{{ route('doctors.educations.create', $doctor) }}" class="btn btn-primary btn-sm">
                                <i data-feather="plus"></i> Add Education
                            </a>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover table-bordered">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Degree</th>
                                        <th>Institution</th>
                                        <th>Field of Study</th>
                                        <th>Year</th>
                                        <th>Status</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($educations as $education)
                                        <tr class="education-{{ $education->id }}">
                                            <td>{{ $education->id }}</td>
                                            <td>{{ $education->degree }}</td>
                                            <td>{{ $education->institution }}</td>
                                            <td>{{ $education->field_of_study }}</td>
                                            <td>{{ $education->year_completed }}</td>
                                            <td>
                                                @php
                                                    $badge = $education->status ? 'danger' : 'success';
                                                    $status = $education->status ? 'Deactive' : 'Active';
                                                @endphp
                                                <button type="button"
                                                    onClick="statusFunction({{ $education->id }}, 'education')"
                                                    class="shadow-none badge badge-light-{{ $badge }} warning changestatus{{ $education->id }} bs-tooltip"
                                                    data-toggle="tooltip" data-placement="top" title="Status">{{ $status }}</button>
                                            </td>
                                            <td class="text-center">
                                                <a href="{{ route('doctors.educations.edit', [$doctor, $education]) }}" class="action-btn btn-edit bs-tooltip me-2" data-toggle="tooltip" title="Edit">
                                                    <i data-feather="edit"></i>
                                                </a>
                                                <a href="javascript:void(0)"
                                                    onClick="deleteFunction({{ $education->id }}, 'education')"
                                                    class="action-btn btn-edit bs-tooltip delete{{ $education->id }}"
                                                    data-toggle="tooltip" title="Delete">
                                                    <i data-feather="trash-2"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center text-muted py-4">
                                                No education records yet. <a href="{{ route('doctors.educations.create', $doctor) }}">Add the first one</a>.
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
            :delete-route="route('doctors.educations.delete', $doctor)"
            :status-route="route('doctors.educations.status', $doctor)"
        />
    @stop
</x-dashboard-layout>