<?php

namespace App\DataTables;

use App\Models\Menu;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Support\Str;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class MenuDataTable extends DataTable
{
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->setRowClass(fn ($row) => Str::snake(class_basename($row)).'-'.$row->id)
            ->addColumn('status', function ($row) {
                $name = Str::snake(class_basename($row));
                $badge = $row->status == 0 ? 'success' : 'danger';
                $statusText = $row->status == 0 ? 'Active' : 'Deactive';

                return '<button type="button"
                            onClick="statusFunction('.$row->id.', \''.$name.'\')"
                            class="shadow-none badge badge-light-'.$badge.' warning changestatus'.$row->id.' bs-tooltip"
                            data-toggle="tooltip" data-placement="top" title="Status">'.$statusText.'</button>';
            })
            ->addColumn('type', function ($row) {
                return MENUTYPE ? '<span class="badge badge-light-'.BADGE[$row->type].' mb-2 me-4">'.MENUTYPE[$row->type].'</span>' : 'N/A';
            })
            ->addColumn('group', function ($row) {
                return $row->group ? ucfirst($row->group->title) : 'N/A';
            })

            ->addColumn('action', function ($row) {
                $name = Str::snake(class_basename($row));
                $edit = route('menus.edit', $row->id);

                return '<a href="'.$edit.'" class="action-btn btn-edit bs-tooltip me-2" data-toggle="tooltip" title="Edit">
                            <i data-feather="edit"></i>
                        </a>
                        <a href="javascript:void(0)" onClick="deleteFunction('.$row->id.', \''.$name.'\')"
                           class="action-btn btn-edit bs-tooltip delete'.$row->id.'" data-toggle="tooltip" title="Delete">
                            <i data-feather="trash-2"></i>
                        </a>';
            })
            ->rawColumns(['action', 'status', 'type', 'group', 'parent'])
            ->setRowId('id');
    }

    public function query(Menu $model): QueryBuilder
    {
        // Eager-load related group and parent menu (include id in selected columns)
        return $model->newQuery()->with(['group:id,title', 'parent:id,title', 'menu:id,title']);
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
            Column::make('group')->title('Group Name'),
            Column::make('type')->title('Type'),
            Column::make('position')->title('Position'),
            Column::make('title')->title('Title'),
            Column::make('url')->title('Url'),
            Column::computed('status'),
            Column::computed('action')->exportable(false)->printable(false)->width(60)->addClass('text-center'),
        ];
    }
}
