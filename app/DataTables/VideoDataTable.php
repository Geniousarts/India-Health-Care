<?php

namespace App\DataTables;

use App\Models\Doctor;
use App\Models\Video;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Support\Str;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class VideoDataTable extends DataTable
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
            ->editColumn('url', function ($row) {
                return '<a href="'.$row->url.'" target="_blank" rel="noopener">'.Str::limit($row->url, 50).'</a>';
            })
            ->addColumn('owner', function ($row) {
                $label = $row->owner?->full_name ?? $row->owner?->name ?? '';
                if (! $label) {
                    return '';
                }
                $type = Str::headline(class_basename($row->owner));
                $badge = $row->owner instanceof Doctor ? 'info' : 'success';

                return "<span class='badge badge-{$badge}'>{$type}</span> {$label}";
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

            ->addColumn('action', function ($row) {
                $name = Str::snake(class_basename($row));
                $edit = route('videos.edit', $row->id);

                return '<a href="'.$edit.'" class="action-btn btn-edit bs-tooltip me-2" data-toggle="tooltip" title="Edit">
                            <i data-feather="edit"></i>
                        </a>
                        <a href="javascript:void(0)" onClick="deleteFunction('.$row->id.', \''.$name.'\')"
                           class="action-btn btn-edit bs-tooltip delete'.$row->id.'" data-toggle="tooltip" title="Delete">
                            <i data-feather="trash-2"></i>
                        </a>';
            })
            ->rawColumns(['checkbox', 'select_all', 'url', 'owner', 'action', 'status'])
            ->setRowId('id');
    }

    public function query(Video $model): QueryBuilder
    {
        return $model->newQuery()
            ->with('owner');
    }

    public function html()
    {
        return $this->builder()
            ->setTableId('video-table')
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
            Column::make('title')->title('Title'),
            Column::make('url')->title('Url'),
            Column::computed('owner')->title('Owner')->orderable(false)->searchable(false),
            Column::computed('status'),
            Column::computed('action')->exportable(false)->printable(false)->width(60)->addClass('text-center'),
        ];
    }
}
