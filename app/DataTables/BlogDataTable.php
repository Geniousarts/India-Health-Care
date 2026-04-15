<?php

namespace App\DataTables;

use App\Models\Blog;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Support\Str;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class BlogDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->setRowClass(fn ($row) => Str::snake(class_basename($row)).'-'.$row->id)
            /**
             * STATUS COLUMN
             */
            ->addColumn('blog_category', function ($row) {
                $name = $row->category?->name;

                return $name;
            })
            ->filterColumn('blog_category', function ($query, $keyword) {
                $query->whereHas('category', function ($q) use ($keyword) {
                    $q->where('name', 'like', "%{$keyword}%");
                });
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
            // Action column (edit + delete only)
            ->addColumn('action', function ($row) {
                $name = Str::snake(class_basename($row));
                $edit = route('blog.edit', $row->id);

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

            ->rawColumns(['blog_category', 'status', 'action'])
            ->setRowId('id');
    }

    /**
     * Query source
     */
    public function query(Blog $model): QueryBuilder
    {
        return $model->newQuery()
            ->select([
                'blogs.id',
                'blogs.post_title',
                'blogs.status',
                'blogs.blogcat_id',
            ])
            ->with([
                // Load only required fields from category
                'category:id,name',
            ]);
    }

    /**
     * HTML Builder
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('blog-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(0, 'asc')

            ->parameters([
                'processing' => true,
                'serverSide' => true,
                'pageLength' => 10,
                'lengthMenu' => [[10, 25, 50, 100], [10, 25, 50, 100]],

                'drawCallback' => 'function () {
                    feather.replace();
                }',

                'dom' => "<'dt--top-section'<'row'
                        <'col-md-6 d-flex align-items-center'lB>
                        <'col-md-6 d-flex justify-content-end'f>
                    >>".
                    "<'table-responsive'tr>".
                    "<'dt--bottom-section d-flex justify-content-between'
                        <'dt--info'i>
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
     * Columns definition
     */
    public function getColumns(): array
    {
        return [
            Column::make('id')->title('ID'),
            Column::computed('blog_category')
                ->title('Category ID')->searchable(true),
            Column::make('post_title')
                ->title('Title')
                ->searchable(true),

            Column::computed('status')
                ->title('Status')
                ->searchable(false)
                ->orderable(false),

            Column::computed('action')
                ->exportable(false)
                ->printable(false)
                ->width(80)
                ->addClass('text-center'),
        ];
    }

    /**
     * Export filename
     */
    protected function filename(): string
    {
        return 'Blog_'.now()->format('YmdHis');
    }
}
