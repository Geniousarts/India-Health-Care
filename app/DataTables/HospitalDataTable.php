<?php

namespace App\DataTables;

use App\Models\Hospital;
use Illuminate\Support\Str;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class HospitalDataTable extends DataTable
{
    public function dataTable($query)
    {
        $dataTable = new EloquentDataTable($query);

        return $dataTable
            ->setRowClass(fn ($row) => Str::snake(class_basename($row)).'-'.$row->id)
            ->addColumn('checkbox', function ($row) {
                return '<input type="checkbox" class="mixed_child" value="'.$row->id.'">';
            })
            ->addColumn('doctors_count', function ($row) {
                return '<span class="badge bg-'.($row->doctors_count > 0 ? 'info' : 'danger').'">'.$row->doctors_count.'</span>';
            })
            ->filterColumn('doctors_count', function ($query, $keyword) {
                $query->whereRaw(
                    '(select count(*) from doctors where doctors.hospital_id = hospitals.id) like ?',
                    ["%{$keyword}%"]
                );
            })

            // Separate status column
            ->addColumn('status', function ($row) {
                $name = Str::snake(class_basename($row));
                $badge = $row->status == 1 ? 'danger' : 'success';
                $status = $row->status == 0 ? 'Active' : 'Deactive';

                return '<button type="button"
                            onClick="statusFunction('.$row->id.', \''.$name.'\')"
                            class="shadow-none badge badge-light-'.$badge.' warning changestatus'.$row->id.' bs-tooltip"
                            data-toggle="tooltip" data-placement="top" title="Status"
                            data-original-title="Status">'.$status.'</button>';
            })

            // Action column (edit + delete only)
            ->addColumn('action', function ($row) {
                $name = Str::snake(class_basename($row));
                $edit = route('hospitals.edit', $row->id);
                $videos = route('hospitals.videos.index', $row->id);

                return
                '<a href="'.$edit.'"
                        class="action-btn btn-edit bs-tooltip me-2"
                        data-toggle="tooltip" data-placement="top" title="Edit"
                        data-bs-original-title="Edit">
                        <i data-feather="edit"></i>
                    </a>'
                .'<a href="'.$videos.'"
                        class="action-btn btn-edit bs-tooltip me-2"
                        data-toggle="tooltip" data-placement="top" title="Manage Videos"
                        data-bs-original-title="Manage Videos">
                        <i data-feather="video"></i>
                    </a>'
                .' <a href="javascript:void(0)"
                        onClick="deleteFunction('.$row->id.', \''.$name.'\')"
                        class="action-btn btn-edit bs-tooltip me-2 delete'.$row->id.'"
                        data-toggle="tooltip" data-placement="top" title="Delete"
                        data-bs-original-title="Delete">
                        <i data-feather="trash-2"></i>
                    </a>';
            })
            ->rawColumns(['checkbox', 'doctors_count', 'doctors', 'status', 'action']);
    }

    public function query(Hospital $model)
    {
        return $model->newQuery()->select('id', 'name', 'phone', 'email')->withCount('doctors');
    }

    public function html()
    {
        return $this->builder()
            ->setTableId('hospital-table')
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
            Column::make('name')->title('Name'),
            Column::computed('doctors_count')->title('Total Doctors'),
            Column::make('phone')->title('Phone'),
            Column::make('email')->title('Email'),
            Column::computed('status')->title('Status')->orderable(false)->searchable(false),
            Column::computed('action')->exportable(false)->printable(false)->width(60)->addClass('text-center'),
        ];
    }

    protected function filename(): string
    {
        return 'Hospitals_'.date('YmdHis');
    }
}
