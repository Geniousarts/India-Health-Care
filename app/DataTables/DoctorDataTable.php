<?php

namespace App\DataTables;

use App\Models\Doctor;
use Illuminate\Support\Str;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class DoctorDataTable extends DataTable
{
    public function dataTable($query)
    {
        $dataTable = new EloquentDataTable($query);

        return $dataTable
            ->setRowClass(fn ($row) => Str::snake(class_basename($row)).'-'.$row->id)
            ->addColumn('checkbox', function ($row) {
                return '<input type="checkbox" class="mixed_child" value="'.$row->id.'">';
            })
            ->addColumn('image', function ($row) {
                $img = ! empty($row->profile_image) || file_exists(asset($row->profile_image)) ? asset($row->profile_image) : url('upload/no_image.jpg');

                return '<img style="width: 50px; height: 50px;" class="rounded-circle"
                                                    src="'.$img.'"
                                                    alt="profile">';
            })
            ->addColumn('consultation_price', function ($row) {
                return '<span class="badge badge-primary"> '.MONEY.abs($row->consultation_price).'</span>';
            })

            // Doctor Name
            ->addColumn('name', function ($row) {
                return trim($row->first_name.' '.$row->middle_name.' '.$row->last_name).
                    '<br><span class="badge badge-light"> '.$row->email.' </span>'.
                    '<br><span class="badge badge-light"> '.$row->phone.' </span>';
            })
            ->filterColumn('name', function ($query, $keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('first_name', 'like', "%{$keyword}%")
                        ->orWhere('middle_name', 'like', "%{$keyword}%")
                        ->orWhere('last_name', 'like', "%{$keyword}%")
                        ->orWhere('email', 'like', "%{$keyword}%")
                        ->orWhere('phone', 'like', "%{$keyword}%");
                });
            })

            // Hospital
            ->addColumn('hospital', function ($row) {
                return "<span class='badge badge-success'>".($row->hospital?->name ?? '').'</span>';
            })
            ->filterColumn('hospital', function ($query, $keyword) {
                $query->whereHas('hospital', function ($q) use ($keyword) {
                    $q->where('hospitals.name', 'like', "%{$keyword}%");
                });
            })

            // Specialties
            ->addColumn('specialties', function ($row) {
                return $row->specialties->map(function ($specialty) {
                    return "<span class='badge badge-info'>".$specialty->name.'</span>';
                })->implode(' ');
            })
            ->addColumn('gender', function ($row) {
                return "<span class='badge badge-info'>".ucfirst($row->gender).'</span>';
            })
            ->addColumn('rating', function ($row) {
                return abs($row->rating).' / 5';
            })
            // Status button
            ->addColumn('status', function ($row) {
                $name = Str::snake(class_basename($row));
                $badge = $row->status == 1 ? 'danger' : 'success';
                $status = $row->status == 0 ? 'Active' : 'Deactive';

                return '<button type="button"
                        onClick="statusFunction('.$row->id.', \''.$name.'\')"
                        class="shadow-none badge badge-light-'.$badge.' warning changestatus'.$row->id.' bs-tooltip"
                        data-toggle="tooltip" data-placement="top" title="Status">'.$status.'</button>';
            })

            // Action buttons
            ->addColumn('action', function ($row) {

                $name = Str::snake(class_basename($row));
                $edit = route('doctors.edit', $row->id);
                $educations = route('doctors.educations.index', $row->id);
                $videos = route('doctors.videos.index', $row->id);

                return '<a href="'.$edit.'"
                            class="action-btn btn-edit bs-tooltip me-2"
                            data-toggle="tooltip" title="Edit">
                            <i data-feather="edit"></i>
                        </a>
                        <a href="'.$educations.'"
                            class="action-btn btn-edit bs-tooltip me-2"
                            data-toggle="tooltip" title="Manage Education">
                            <i data-feather="book"></i>
                        </a>
                        <a href="'.$videos.'"
                            class="action-btn btn-edit bs-tooltip me-2"
                            data-toggle="tooltip" title="Manage Videos">
                            <i data-feather="video"></i>
                        </a>
                        <a href="javascript:void(0)"
                            onClick="deleteFunction('.$row->id.', \''.$name.'\')"
                            class="action-btn btn-edit bs-tooltip me-2 delete'.$row->id.'"
                            data-toggle="tooltip" title="Delete">
                            <i data-feather="trash-2"></i>
                        </a>';
            })

            ->rawColumns(['checkbox', 'name', 'gender', 'consultation_price', 'rating', 'image', 'hospital', 'specialties', 'status', 'action']);
    }

    public function query(Doctor $model)
    {
        return $model->newQuery()
            ->with(['hospital', 'specialties'])
            ->when(request()->filled('specialty'), function ($query) {
                $query->whereHas('specialties', function ($q) {
                    $q->where('specialties.id', request('specialty'));
                });
            })
            ->select('id', 'first_name', 'profile_image', 'middle_name', 'last_name', 'gender', 'email', 'phone', 'consultation_price', 'rating', 'status', 'hospital_id', 'created_at');
    }

    public function html()
    {
        return $this->builder()
            ->setTableId('doctor-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(0, 'asc')
            ->parameters([
                'processing' => true,
                'serverSide' => true,
                'pageLength' => 10,
                'lengthMenu' => [10, 25, 50, 100],
                'drawCallback' => 'function() { feather.replace(); }',

                'dom' => "<'dt--top-section'<'row'
                    <'col-md-6'lB>
                    <'col-md-6'f>
                >>
                <'table-responsive'tr>
                <'dt--bottom-section d-flex justify-content-between'
                    <'dt--pages-count'i>
                    <'dt--pagination'p>
                >",

                'buttons' => [
                    ['extend' => 'copy',  'className' => 'btn btn-sm btn-light'],
                    ['extend' => 'csv',   'className' => 'btn btn-sm btn-light'],
                    ['extend' => 'excel', 'className' => 'btn btn-sm btn-light'],
                    ['extend' => 'print', 'className' => 'btn btn-sm btn-light'],
                ],

                'language' => [
                    'info' => 'Showing _START_ to _END_ of _TOTAL_ entries',
                    'infoEmpty' => 'Showing 0 to 0 of 0 entries',
                    'infoFiltered' => '(filtered from _MAX_ total entries)',
                    'lengthMenu' => 'Show _MENU_ entries',
                    'search' => '',
                    'searchPlaceholder' => 'Search...',
                    'paginate' => [
                        'previous' => '<i data-feather="arrow-left"></i>',
                        'next' => '<i data-feather="arrow-right"></i>',
                    ],
                ],
            ]);
    }

    public function getColumns(): array
    {
        return [
            Column::computed('checkbox')
                ->exportable(false)
                ->printable(false)
                ->width(50)
                ->title('<input type="checkbox" class="form-check-input" id="select_all_ids">'),
            Column::make('id')->title('ID'),
            Column::computed('image')->title('Profile Image')->orderable(false)->searchable(false),
            Column::make('name')->title('Doctor Details')->orderable(false),
            Column::computed('gender')->title('Gender'),
            Column::computed('hospital')->name('hospital.name')->title('Hospital')->searchable(true),
            Column::computed('specialties')->title('Specialties')->orderable(false)->searchable(false),

            Column::computed('consultation_price')->title('Consultation Fee'),
            Column::computed('rating')->title('Rating'),
            Column::computed('status')->title('Status')->orderable(false)->searchable(false),
            Column::computed('action')->title('Actions')->exportable(false)->printable(false)->orderable(false)->searchable(false)->width(60)->addClass('text-center'),
        ];
    }

    protected function filename(): string
    {
        return 'Doctors_'.date('YmdHis');
    }
}
