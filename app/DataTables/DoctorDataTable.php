<?php

namespace App\DataTables;

use App\Models\Doctor;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class DoctorDataTable extends DataTable
{
    public function dataTable($query)
    {
        $dataTable = new EloquentDataTable($query);

        return $dataTable
            ->setRowClass(function ($row) {
                return 'doctor-'.$row->id;
            })
            ->addColumn('checkbox', function ($row) {
                return '<input type="checkbox" class="mixed_child" value="'.$row->id.'">';
            })
            // Doctor Name
            ->addColumn('name', function ($row) {
                return trim($row->first_name.' '.$row->middle_name.' '.$row->last_name);
            })

            // Hospital
            ->addColumn('hospital', function ($row) {
                return optional($row->hospital)->name ?? '-';
            })

            ->addColumn('info', function ($row) {
                return 'E: '.$row->email.'<br> P: '.$row->phone;
            })
            // Status button
            ->addColumn('status', function ($row) {
                $name = 'Doctor';
                $badge = $row->status == 1 ? 'danger' : 'success';
                $status = $row->status == 0 ? 'Active' : 'Deactive';

                return '<button type="button"
                        onClick="statusFunction('.$row->id.', \''.$name.'\')"
                        class="shadow-none badge badge-light-'.$badge.' warning changestatus'.$row->id.' bs-tooltip"
                        data-toggle="tooltip" data-placement="top" title="Status">'.$status.'</button>';
            })

            // Action buttons
            ->addColumn('action', function ($row) {

                $name = 'Doctor';
                $edit = route('doctors.edit', $row->id);

                return '<a href="'.$edit.'"
                            class="action-btn btn-edit bs-tooltip me-2"
                            data-toggle="tooltip" title="Edit">
                            <i data-feather="edit"></i>
                        </a>

                        <a href="javascript:void(0)"
                            onClick="deleteFunction('.$row->id.', \''.$name.'\')"
                            class="action-btn btn-edit bs-tooltip me-2 delete'.$row->id.'"
                            data-toggle="tooltip" title="Delete">
                            <i data-feather="trash-2"></i>
                        </a>';
            })

            ->rawColumns(['checkbox', 'status', 'action', 'info']);
    }

    public function query(Doctor $model)
    {
        return $model->newQuery()
            ->with('hospital')
            ->select('id', 'first_name', 'middle_name', 'last_name', 'email', 'phone', 'consultation_price', 'rating', 'status', 'hospital_id', 'created_at');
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
            Column::make('name')->name('first_name')->title('Doctor Name'),
            Column::make('hospital')->name('hospital.name')->title('Hospital'),
            Column::make('info')->name('email')->title('Info'),
            Column::make('consultation_price')->title('Consultation Fee'),
            Column::make('rating')->title('Rating'),
            Column::computed('status')->title('Status')->orderable(false)->searchable(false),
            Column::computed('action')->title('Actions')->exportable(false)->printable(false)->orderable(false)->searchable(false)->width(60)->addClass('text-center'),
        ];
    }

    protected function filename(): string
    {
        return 'Doctors_'.date('YmdHis');
    }
}
