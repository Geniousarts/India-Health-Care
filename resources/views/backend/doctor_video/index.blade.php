<x-dashboard-layout>
    @section('title', 'Manage Videos - ' . $doctor->full_name)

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
                            <h6 class="card-title fw-bold mb-0">Videos - {{ $doctor->full_name }}</h6>
                            <a href="{{ route('doctors.videos.create', $doctor) }}" class="btn btn-primary btn-sm">
                                <i data-feather="plus"></i> Add Video
                            </a>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover table-bordered">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Title</th>
                                        <th>Url</th>
                                        <th>Status</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($videos as $video)
                                        <tr class="video-{{ $video->id }}">
                                            <td>{{ $video->id }}</td>
                                            <td>{{ $video->title }}</td>
                                            <td>
                                                <a href="{{ $video->url }}" target="_blank" rel="noopener">{{ \Illuminate\Support\Str::limit($video->url, 50) }}</a>
                                            </td>
                                            <td>
                                                @php
                                                    $badge = $video->status ? 'danger' : 'success';
                                                    $status = $video->status ? 'Deactive' : 'Active';
                                                @endphp
                                                <button type="button"
                                                    onClick="statusFunction({{ $video->id }}, 'video')"
                                                    class="shadow-none badge badge-light-{{ $badge }} warning changestatus{{ $video->id }} bs-tooltip"
                                                    data-toggle="tooltip" data-placement="top" title="Status">{{ $status }}</button>
                                            </td>
                                            <td class="text-center">
                                                <a href="{{ route('doctors.videos.edit', [$doctor, $video]) }}" class="action-btn btn-edit bs-tooltip me-2" data-toggle="tooltip" title="Edit">
                                                    <i data-feather="edit"></i>
                                                </a>
                                                <a href="javascript:void(0)"
                                                    onClick="deleteFunction({{ $video->id }}, 'video')"
                                                    class="action-btn btn-edit bs-tooltip delete{{ $video->id }}"
                                                    data-toggle="tooltip" title="Delete">
                                                    <i data-feather="trash-2"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-4">
                                                No videos yet. <a href="{{ route('doctors.videos.create', $doctor) }}">Add the first one</a>.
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
            :delete-route="route('doctors.videos.delete', $doctor)"
            :status-route="route('doctors.videos.status', $doctor)"
        />
    @stop
</x-dashboard-layout>