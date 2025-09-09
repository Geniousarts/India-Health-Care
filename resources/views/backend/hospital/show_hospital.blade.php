<x-dashboard-layout>
    @section('title', breadcrumb())

    <div class="seperator-header layout-top-spacing">
        <a href="{{ route('hospitals.create') }}">
            <h4 class="">Add Hospital</h4>
        </a>
    </div>

    <div class="page-content">
        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title fw-bold">All Hospitals</h6>

                        <div class="table-responsive">
                            <table id="html5-extension" class="table dt-table-hover">
                                <thead>
                                    <tr>
                                        <th>-</th>
                                        <th>ID</th>
                                        <th>Logo</th>
                                        <th>Name</th>
                                        <th>Phone</th>
                                        <th>Email</th>
                                        <th>Status</th>
                                        <th>Created</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($hospitals as $hospital)
                                        <tr class="hospital-{{ $hospital->id }}">
                                            <td>
                                                <span class="form-check form-check-primary">
                                                    <input class="form-check-input mixed_child"
                                                        value="{{ $hospital->id }}" type="checkbox">
                                                </span>
                                            </td>
                                            <td>{{ $hospital->id }}</td>
                                            <td>
                                                @php
                                                    $logo = $hospital->logo ? $hospital->logo : '/upload/no_image.jpg';
                                                @endphp
                                                <img src="{{ asset($logo) }}"
                                                    class="img-thumbnail img-fluid w-10">
                                            </td>
                                            <td>{{ $hospital->name }}</td>
                                            <td>{{ $hospital->phone }}</td>
                                            <td>{{ $hospital->email }}</td>
                                            <td class="text-center">
                                                <button type="button"
                                                    onClick="statusFunction({{ $hospital->id }}, 'hospitals')"
                                                    class="shadow-none badge badge-light-{{ $hospital->status == 1 ? 'danger' : 'success' }} warning changestatus{{ $hospital->id }}">
                                                    {{ $hospital->status == 1 ? 'Deactive' : 'Active' }}
                                                </button>
                                            </td>
                                            <td>{{ $hospital->created_at->format('d M Y') }}</td>
                                            <td class="text-center">
                                                <div class="action-btns">
                                                    <a href="{{ route('hospitals.edit', $hospital->id) }}"
                                                        class="action-btn btn-edit me-2"
                                                        title="Edit">
                                                        <i data-feather="edit"></i>
                                                    </a>
                                                    <a href="javascript:void(0)"
                                                        onClick="deleteFunction({{ $hospital->id }},'Hospitals')"
                                                        class="action-btn btn-edit delete{{ $hospital->id }}"
                                                        title="Delete">
                                                        <i data-feather="trash-2"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            @if ($hospitals->count() != 0)
                                <div class="ms-3">
                                    <button id="deleteall" onClick="deleteAllFunction('Hospitals')"
                                        class="btn btn-danger mb-2 me-4">
                                        <span class="btn-text-inner">Delete Selected</span>
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if ($hospitals->count() != 0)
        <script type="text/javascript">
            function deleteAllFunction(table) {
                var checkboxes = document.querySelectorAll('.mixed_child');
                var checkedValues = [];

                checkboxes.forEach(function(checkbox) {
                    if (checkbox.checked) {
                        checkedValues.push(checkbox.value);
                    }
                });

                if (checkedValues.length === 0) {
                    toastr.warning("Please check at least one checkbox.");
                } else {
                    var crf = '{{ csrf_token() }}';
                    $.post("{{ route('hospitals.delete') }}", {
                        _token: crf,
                        id: checkedValues,
                        table: table
                    }, function(data) {
                        toastr.success("Selected Hospitals Deleted");
                        checkedValues.forEach(function(val) {
                            document.querySelector('.hospital-' + val).remove();
                        });
                    });
                }
            }

            function statusFunction(id, table) {
                const swalWithBootstrapButtons = Swal.mixin({
                    customClass: {
                        confirmButton: 'btn btn-success',
                        cancelButton: 'btn btn-danger'
                    },
                    buttonsStyling: false
                })

                Swal.fire({
                    title: 'Are you sure?',
                    text: "You want to change the status!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, Change it!',
                    cancelButtonText: 'No, cancel!',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        var crf = '{{ csrf_token() }}';
                        $.post("{{ route('hospitals.status') }}", {
                            _token: crf,
                            id: id,
                            table: table
                        }, function(data) {
                            var elems = document.querySelector('.warning.changestatus' + id);
                            if (data == 'active') {
                                elems.classList.remove("badge-light-danger");
                                elems.classList.add("badge-light-success");
                                elems.innerText = 'Active';
                                toastr.success("Status Active");
                            } else {
                                elems.classList.remove("badge-light-success");
                                elems.classList.add("badge-light-danger");
                                elems.innerText = 'Deactive';
                                toastr.warning("Status Deactivated");
                            }
                        });
                    }
                })
            }

            function deleteFunction(id, table) {
                const swalWithBootstrapButtons = Swal.mixin({
                    customClass: {
                        confirmButton: 'btn btn-success',
                        cancelButton: 'btn btn-danger'
                    },
                    buttonsStyling: false
                })

                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'No, cancel!',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        var crf = '{{ csrf_token() }}';
                        $.post("{{ route('hospitals.delete') }}", {
                            _token: crf,
                            id: id,
                            table: table
                        }, function(data) {
                            document.querySelector('.hospital-' + id).remove();
                            toastr.success("Hospital " + id + " Deleted");
                        });
                    }
                })
            }
        </script>
    @endif
</x-dashboard-layout>
