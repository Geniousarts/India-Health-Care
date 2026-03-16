<?php

namespace App\DataTables;

use App\Models\Service;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\EloquentDataTable;

class ServiceDataTable extends DataTable
{
    public function dataTable($query)
    {
        $dataTable = new EloquentDataTable($query);

        return $dataTable
            ->setRowClass(function ($row) {
                return 'service-' . $row->id;
            })

            // Status toggle button
            ->addColumn('status', function ($row) {

                $name = "Service";
                $badge = $row->status == 1 ? 'danger' : 'success';
                $status = $row->status == 0 ? 'Active' : 'Deactive';

                return '<button type="button"
                        onClick="statusFunction(' . $row->id . ', \'' . $name . '\')"
                        class="shadow-none badge badge-light-' . $badge . ' warning changestatus' . $row->id . ' bs-tooltip"
                        data-toggle="tooltip"
                        title="Status">' . $status . '</button>';
            })

            // Action buttons
            ->addColumn('action', function ($row) {

                $name = "Service";
                $edit = route('services.edit', $row->id);

                return '<a href="' . $edit . '"
                        class="action-btn btn-edit bs-tooltip me-2"
                        data-toggle="tooltip"
                        title="Edit">
                        <i data-feather="edit"></i>
                    </a>

                    <a href="javascript:void(0)"
                        onClick="deleteFunction(' . $row->id . ', \'' . $name . '\')"
                        class="action-btn btn-edit bs-tooltip me-2 delete' . $row->id . '"
                        data-toggle="tooltip"
                        title="Delete">
                        <i data-feather="trash-2"></i>
                    </a>';
            })

            ->rawColumns(['status','action']);
    }

    public function query(Service $model)
    {
        return $model->newQuery()->select('id','name','text','status');
    }

    public function html()
    {
        return $this->builder()
            ->setTableId('service-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(0)
            ->parameters([
                'processing' => true,
                'serverSide' => true,
                'pageLength' => 25,
                'lengthMenu' => [10,25,50,100],
                'drawCallback' => 'function() { feather.replace(); }',

                'dom' =>
                    "<'dt--top-section'<'row' ".
                        "<'col-sm-12 col-md-6 d-flex justify-content-md-start justify-content-center'lB>".
                        "<'col-sm-12 col-md-6 d-flex justify-content-md-end justify-content-center mt-md-0 mt-3'f>".
                    ">>".
                    "<'table-responsive'tr>".
                    "<'dt--bottom-section d-sm-flex justify-content-sm-between text-center' ".
                        "<'dt--pages-count mb-sm-0 mb-3'i>".
                        "<'dt--pagination'p>".
                    ">",

                'buttons' => [
                    ['extend'=>'copy','className'=>'btn btn-sm btn-light'],
                    ['extend'=>'csv','className'=>'btn btn-sm btn-light'],
                    ['extend'=>'excel','className'=>'btn btn-sm btn-light'],
                    ['extend'=>'print','className'=>'btn btn-sm btn-light'],
                ],

                'oLanguage' => [
                    'sInfo' => 'Showing page _PAGE_ of _PAGES_',
                    'sSearchPlaceholder' => 'Search...',
                    'sLengthMenu' => 'Results : _MENU_',
                ],
            ]);
    }

    protected function getColumns()
    {
        return [

            ['data'=>'id','name'=>'id','title'=>'ID'],

            ['data'=>'name','name'=>'name','title'=>'Service Name'],

            ['data'=>'text','name'=>'text','title'=>'Description'],

            [
                'data'=>'status',
                'name'=>'status',
                'title'=>'Status',
                'orderable'=>false,
                'searchable'=>false
            ],

            [
                'data'=>'action',
                'name'=>'action',
                'title'=>'Actions',
                'orderable'=>false,
                'searchable'=>false
            ],
        ];
    }

    protected function filename(): string
    {
        return 'Services_' . date('YmdHis');
    }
}
