<?php
namespace App\DataTables;

use App\Models\Hospital;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\Html\Column;

class HospitalDataTable extends DataTable
{
    public function dataTable($query)
    {
        $dataTable = new EloquentDataTable($query);

        return $dataTable
            ->setRowClass(function ($row) {
                return 'hospital-' . $row->id;
            })
               ->addColumn('checkbox', function ($row) {
                return '<input type="checkbox" class="mixed_child" value="'.$row->id.'">';
            })
            // Separate status column
            ->addColumn('status', function ($row) {
                $name   = "Hospital";
                $badge  = $row->status == 1 ? 'danger' : 'success';
                $status = $row->status == 0 ? 'Active' : 'Deactive';

                return '<button type="button"
                            onClick="statusFunction(' . $row->id . ', \'' . $name . '\')"
                            class="shadow-none badge badge-light-' . $badge . ' warning changestatus' . $row->id . ' bs-tooltip"
                            data-toggle="tooltip" data-placement="top" title="Status"
                            data-original-title="Status">' . $status . '</button>';
            })

            // Action column (edit + delete only)
            ->addColumn('action', function ($row) {
                $name = "Hospital";
                $edit = route('hospitals.edit', $row->id);

                return
                '<a href="' . $edit . '"
                        class="action-btn btn-edit bs-tooltip me-2"
                        data-toggle="tooltip" data-placement="top" title="Edit"
                        data-bs-original-title="Edit">
                        <i data-feather="edit"></i>
                    </a>'
                . ' <a href="javascript:void(0)"
                        onClick="deleteFunction(' . $row->id . ', \'' . $name . '\')"
                        class="action-btn btn-edit bs-tooltip me-2 delete' . $row->id . '"
                        data-toggle="tooltip" data-placement="top" title="Delete"
                        data-bs-original-title="Delete">
                        <i data-feather="trash-2"></i>
                    </a>';
            })
            ->rawColumns(['checkbox', 'status', 'action']);
    }

    public function query(Hospital $model)
    {
        return $model->newQuery()->select('id', 'name', 'phone', 'email');
    }

    public function html()
    {
        return $this->builder()
            ->setTableId('hospital-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(0)
            ->parameters([
                'processing'   => true,
                'serverSide'   => true,
                'pageLength'   => 25,
                'lengthMenu'   => [10, 25, 50, 100],
                'drawCallback' => 'function() { feather.replace(); }',

                // Custom DOM layout
                'dom'          =>
                // Top section
                "<'dt--top-section'<'row' " .
                "<'col-sm-12 col-md-6 d-flex justify-content-md-start justify-content-center'lB>" .
                "<'col-sm-12 col-md-6 d-flex justify-content-md-end justify-content-center mt-md-0 mt-3'f>" .
                ">>" .

                // Table
                "<'table-responsive' tr>" .

                // Bottom section
                "<'dt--bottom-section d-sm-flex justify-content-sm-between text-center' " .
                "<'dt--pages-count mb-sm-0 mb-3'i>" .
                "<'dt--pagination'p>" .
                ">",

                // Export Buttons
                'buttons'      => [
                    [
                        'extend'    => 'copy',
                        'className' => 'btn btn-sm btn-light',
                    ],
                    [
                        'extend'    => 'csv',
                        'className' => 'btn btn-sm btn-light',
                    ],
                    [
                        'extend'    => 'excel',
                        'className' => 'btn btn-sm btn-light',
                    ],
                    [
                        'extend'    => 'print',
                        'className' => 'btn btn-sm btn-light',
                    ],
                ],

                // Custom language options
                'oLanguage'    => [
                    'oPaginate'          => [
                        'sPrevious' => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                        class="feather feather-arrow-left">
                                        <line x1="19" y1="12" x2="5" y2="12"></line>
                                        <polyline points="12 19 5 12 12 5"></polyline>
                                    </svg>',
                        'sNext'     => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                    class="feather feather-arrow-right">
                                    <line x1="5" y1="12" x2="19" y2="12"></line>
                                    <polyline points="12 5 19 12 12 19"></polyline>
                                </svg>',
                    ],
                    'sInfo'              => 'Showing page _PAGE_ of _PAGES_',
                    'sSearch'            => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                    class="feather feather-search">
                                    <circle cx="11" cy="11" r="8"></circle>
                                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                </svg>',
                    'sSearchPlaceholder' => 'Search...',
                    'sLengthMenu'        => 'Results : _MENU_',
                ],
                'pageLength'   => 10,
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
        Column::make('phone')->title('Phone'),
        Column::make('email')->title('Email'),
        Column::computed('status')->title('Status')->orderable(false)->searchable(false),
         Column::computed('action')->exportable(false)->printable(false)->width(60)->addClass('text-center'),
    ];
}

    protected function filename(): string
    {
        return 'Hospitals_' . date('YmdHis');
    }
}
