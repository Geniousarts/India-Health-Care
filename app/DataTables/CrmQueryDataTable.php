<?php

namespace App\DataTables;

use App\DataTables\Traits\SelectableDataTableTrait;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\QueryDataTable;
use Yajra\DataTables\Services\DataTable;

abstract class CrmQueryDataTable extends DataTable
{
    use SelectableDataTableTrait;

    protected string $tableName;
    protected string $dataTableName;

    protected string $routePrefix = '';
    protected string $permissionPrefix = '';

    /**
     * @var array<int, string>
     */
    protected array $displayColumns = [];

    public function dataTable(Builder $query): QueryDataTable
    {
        return $this->addSelectableColumn(
            (new QueryDataTable($query))
                ->setRowClass(fn ($row): string => $this->rowClassForSelect($row))

                ->addColumn('action', function ($row): string {

                    // ❌ No route → no action
                    if (empty($this->routePrefix)) {
                        return '-';
                    }

                    $actions = [];

                    $user = auth()->user();

                    // ✅ EDIT
                    if (
                        $user &&
                        $this->permissionPrefix &&
                        Route::has("{$this->routePrefix}.edit") &&
                        $user->can("{$this->permissionPrefix}.edit")
                    ) {
                        $actions[] = '<a href="' . route("{$this->routePrefix}.edit", $row->id) . '"
                            class="action-btn btn-edit me-2"
                            title="Edit">
                            <i data-feather="edit"></i>
                        </a>';
                    }

                    // ✅ DELETE
                    if (
                        $user &&
                        $this->permissionPrefix &&
                        Route::has("{$this->routePrefix}.destroy") &&
                        $user->can("{$this->permissionPrefix}.delete")
                    ) {
                        $actions[] = '
                            <form method="POST"
                                action="' . route("{$this->routePrefix}.destroy", $row->id) . '"
                                class="d-inline">
                                ' . csrf_field() . '
                                ' . method_field('DELETE') . '
                                <button type="submit"
                                    class="btn btn-inverse-light border-0 bg-white p-0"
                                    onclick="return confirm(\'Are you sure?\')">
                                    <i data-feather="trash-2"></i>
                                </button>
                            </form>';
                    }

                    return empty($actions) ? '-' : implode(' ', $actions);
                })

                ->rawColumns(['select', 'action'])
                ->setRowId('id')
        );
    }

    public function query(): Builder
    {
        return DB::table($this->tableName)
            ->select($this->selectColumns());
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId($this->dataTableName . '-table')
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
                    ['extend' => 'copy', 'className' => 'btn btn-sm btn-light'],
                    ['extend' => 'csv', 'className' => 'btn btn-sm btn-light'],
                    ['extend' => 'excel', 'className' => 'btn btn-sm btn-light'],
                    ['extend' => 'print', 'className' => 'btn btn-sm btn-light'],
                ],

                'oLanguage' => [
                    'oPaginate' => [
                        'sPrevious' => '<i data-feather="arrow-left"></i>',
                        'sNext' => '<i data-feather="arrow-right"></i>',
                    ],
                    'sInfo' => 'Showing page _PAGE_ of _PAGES_',
                    'sSearch' => '<i data-feather="search"></i>',
                    'sSearchPlaceholder' => 'Search...',
                    'sLengthMenu' => 'Results : _MENU_',
                ],
            ]);
    }

    public function getColumns(): array
    {
        $columns = [$this->getSelectableColumn()];

        foreach ($this->displayColumns as $column) {
            $columns[] = Column::make($column)
                ->title(str($column)->headline()->toString());
        }

        // ✅ Action column ALWAYS added
        $columns[] = Column::computed('action')
            ->title('Actions')
            ->exportable(false)
            ->printable(false)
            ->width(80)
            ->addClass('text-center');

        return $columns;
    }

    protected function selectColumns(): array
    {
        return array_values(array_unique([
            'id',
            ...$this->displayColumns
        ]));
    }

    protected function filename(): string
    {
        return str($this->dataTableName)
            ->studly()
            ->append('_' . now()->format('YmdHis'))
            ->toString();
    }
}
