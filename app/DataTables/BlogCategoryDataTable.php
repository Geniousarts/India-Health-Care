<?php

namespace App\DataTables;

use App\Models\Blogcategory;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Support\Str;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class BlogCategoryDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param  QueryBuilder  $query  Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->setRowClass(fn ($row) => Str::snake(class_basename($row)).'-'.$row->id)
            ->addColumn('action', 'country.action')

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
                $edit = route('blogcategory.edit', $row->id);

                return
                    '<a href="'.$edit.'"
                        class="action-btn btn-edit bs-tooltip me-2"
                        data-toggle="tooltip" data-placement="top" title="Edit"
                        data-bs-original-title="Edit">
                        <i data-feather="edit"></i>
                    </a>'
                    .' <a href="javascript:void(0)"
                        onClick="deleteFunction('.$row->id.', \''.$name.'\')"
                        class="action-btn btn-edit bs-tooltip me-2 delete'.$row->id.'"
                        data-toggle="tooltip" data-placement="top" title="Delete"
                        data-bs-original-title="Delete">
                        <i data-feather="trash-2"></i>
                    </a>';
            })
            ->rawColumns(['action', 'status'])
            ->setRowId('id');
    }

    /**
     * Get the query source of dataTable.
     */
    public function query(Blogcategory $model): QueryBuilder
    {
        return $model->newQuery()->select([
            'id',
            'name',
            'status',
        ]);
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('blogcategory-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            // ->dom('Bfrtip')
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

    /**
     * Get the dataTable columns definition.
     */
    public function getColumns(): array
    {
        return [

            Column::make('id'),
            Column::make('name')->title('Name'),
            Column::computed('status'),
            Column::computed('action')
                ->exportable(false)
                ->printable(false)
                ->width(60)
                ->addClass('text-center'),
        ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'BlogCategory_'.date('YmdHis');
    }
}
