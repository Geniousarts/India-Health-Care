<?php

namespace App\DataTables;

use App\Models\Branch;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Support\Str;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class BranchDataTable extends DataTable
{
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->setRowClass(fn ($row) => Str::snake(class_basename($row)).'-'.$row->id)
            ->addColumn('checkbox', function ($row) {
                return '<input type="checkbox" class="form-check-input row-checkbox" value="'.$row->id.'">';
            })
            ->addColumn('select_all', function () {
                return '<input type="checkbox" class="form-check-input select-all" id="select-all">';
            })
            ->addColumn('hospital', function ($row) {
                return $row->hospital?->name;

            })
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
            ->addColumn('image', function ($row) {
                $small_img = ! empty($row->image)
                   ? explode('.', $row->image)[0].'_thumb.'.explode('.', $row->image)[1]
                   : '/upload/no_image.jpg';

                return '<img class="wd-100 rounded-circle"
                                                    src="'.$small_img.'"
                                                    alt="image">';
            })
            ->addColumn('action', function ($row) {
                $name = 'branch';
                $edit = route('branchs.edit', $row->id);

                return '<a href="'.$edit.'" class="action-btn btn-edit bs-tooltip me-2" data-toggle="tooltip" title="Edit">
                            <i data-feather="edit"></i>
                        </a>
                        <a href="javascript:void(0)" onClick="deleteFunction('.$row->id.', \''.$name.'\')"
                           class="action-btn btn-edit bs-tooltip delete'.$row->id.'" data-toggle="tooltip" title="Delete">
                            <i data-feather="trash-2"></i>
                        </a>';
            })
            ->rawColumns(['checkbox', 'image', 'select_all', 'action', 'status'])
            ->setRowId('id');
    }

    public function query(Branch $model): QueryBuilder
    {
        return $model->newQuery();
    }

    public function html()
    {
        return $this->builder()
            ->setTableId('branch-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(1, 'asc')
            ->parameters([
                'processing' => true,
                'serverSide' => true,
                'drawCallback' => 'function() { feather.replace(); }',
                'dom' => " <'dt--top-section'<'row'<'col-md-6'lB><'col-md-6'f>>><'table-responsive'tr><'dt--bottom-section d-flex justify-content-between'<'dt--pages-count'i><'dt--pagination'p>>",
                'buttons' => [
                    ['extend' => 'copy', 'className' => 'btn btn-sm btn-light'],
                    ['extend' => 'csv',  'className' => 'btn btn-sm btn-light'],
                    ['extend' => 'excel', 'className' => 'btn btn-sm btn-light'],
                    ['extend' => 'print', 'className' => 'btn btn-sm btn-light'],
                ],
                'oLanguage' => [
                    'oPaginate' => [
                        'sPrevious' => '<i data-feather="arrow-left"></i>',
                        'sNext' => '<i data-feather="arrow-right"></i>',
                    ],
                    'sSearch' => '<i data-feather="search"></i>',
                    'sSearchPlaceholder' => 'Search...',
                    'sLengthMenu' => 'Results : _MENU_',
                ],
            ]);
    }

    public function getColumns(): array
    {
        return [
            Column::computed('select_all')
                ->title('<input type="checkbox" class="form-check-input" id="select-all">')
                ->searchable(false)
                ->orderable(false)
                ->width(50)
                ->addClass('text-center select-all'),
            Column::make('id')->title('Id'),
            Column::make('name')->title('Name'),
            Column::computed('image')->title('Image'),
            Column::make('address')->title('Address'),
            Column::computed('hospital')->title('Hospital'),
            Column::computed('status'),
            Column::computed('action')->exportable(false)->printable(false)->width(60)->addClass('text-center'),
        ];
    }
}
