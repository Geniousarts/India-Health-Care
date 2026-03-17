<?php

namespace App\DataTables;

use App\Models\Menu;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class MenuDataTable extends DataTable
{
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->setRowClass(fn ($row) => 'row-'.$row->id)
            ->addColumn('status', function ($row) {
                $name = 'Menu';
                $badge = $row->status == 1 ? 'success' : 'danger';
                $statusText = $row->status == 1 ? 'Active' : 'Deactive';

                return '<button type="button"
                            onClick="statusFunction('.$row->id.', \''.$name.'\')"
                            class="shadow-none badge badge-light-'.$badge.' warning changestatus'.$row->id.' bs-tooltip"
                            data-toggle="tooltip" data-placement="top" title="Status">'.$statusText.'</button>';
            })
            ->addColumn('type', function ($row) {
                return MENUTYPE ? ucfirst(MENUTYPE[$row->type]) : 'N/A';
            })
             ->addColumn('group', function ($row) {
                return $row->group ? ucfirst($row->group->title) : 'N/A';
            })
            ->addColumn('parent', function ($row) {
                return $row->parent ? ucfirst($row->parent->title) : 'N/A';
            })
            ->addColumn('action', function ($row) {
                $name = 'menus';
                $edit = route('menus.edit', $row->id);

                return '<a href="'.$edit.'" class="action-btn btn-edit bs-tooltip me-2" data-toggle="tooltip" title="Edit">
                            <i data-feather="edit"></i>
                        </a>
                        <a href="javascript:void(0)" onClick="deleteFunction('.$row->id.', \''.$name.'\')"
                           class="action-btn btn-edit bs-tooltip delete'.$row->id.'" data-toggle="tooltip" title="Delete">
                            <i data-feather="trash-2"></i>
                        </a>';
            })
            ->rawColumns(['action', 'status','type','group','parent'])
            ->setRowId('id');
    }

    public function query(Menu $model): QueryBuilder
    {
        // Eager-load related group and parent menu (include id in selected columns)
        return $model->newQuery()->with(['group:id,title','parent:id,title', 'menu:id,title']);
    }

    public function html()
    {
        return $this->builder()
            ->setTableId('menu-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(0, 'asc')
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
            Column::make('id')->title('Id'),
            Column::make('parent_id')->title('Parent Id'),
            Column::make('title')->title('Title'),
            Column::make('url')->title('Url'),
            Column::make('type')->title('Type'),
            Column::make('position')->title('Position'),
            Column::make('group')->title('Group'),
            Column::computed('status'),
            Column::computed('action')->exportable(false)->printable(false)->width(60)->addClass('text-center'),
        ];
    }
}
