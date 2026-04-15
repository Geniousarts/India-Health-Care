<?php

namespace App\DataTables;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\QueryDataTable;

class ImagePresetsDataTable extends CrmQueryDataTable
{
    protected string $tableName = 'image_presets';

    protected string $dataTableName = 'image-presets';

    public function dataTable(Builder $query): QueryDataTable
    {
        return $this->addSelectableColumn((new QueryDataTable($query))
            ->setRowClass(fn ($row): string => $this->rowClassForSelect($row))
            ->addColumn('code', fn ($row): string => Str::headline($row->name))
            ->addColumn('status', function ($row): string {
                $name = 'imagepresets';
                $badge = $row->status == 1 ? 'danger' : 'success';
                $status = $row->status == 0 ? 'Active' : 'Deactive';

                return '<button type="button"
                            onClick="statusFunction('.$row->id.', \''.$name.'\')"
                            class="shadow-none badge badge-light-'.$badge.' warning changestatus'.$row->id.' bs-tooltip"
                            data-toggle="tooltip" data-placement="top" title="Status"
                            data-original-title="Status">'.$status.'</button>';
            })
            ->addColumn('action', function ($row): string {
                $name = 'imagepresets';
                $edit = route('image_preset.edit', $row->id);

                return '<a href="'.$edit.'"
                        class="action-btn btn-edit bs-tooltip me-2"
                        data-toggle="tooltip" data-placement="top" title="Edit"
                        data-bs-original-title="Edit">
                        <i data-feather="edit"></i>
                    </a>
                    <a href="javascript:void(0)"
                        onClick="deleteFunction('.$row->id.', \''.$name.'\')"
                        class="action-btn btn-edit bs-tooltip me-2 delete'.$row->id.'"
                        data-toggle="tooltip" data-placement="top" title="Delete"
                        data-bs-original-title="Delete">
                        <i data-feather="trash-2"></i>
                    </a>';
            })
            ->rawColumns(['select', 'code', 'status', 'action'])
            ->setRowId('id'));
    }

    public function query(): Builder
    {
        return DB::table($this->tableName)->select(['id', 'name', 'width', 'height', 'status']);
    }

    public function getColumns(): array
    {
        return [
            $this->getSelectableColumn(),
            Column::make('id'),
            Column::make('name')->title('Name'),
            Column::computed('code')->title('Code Name'),
            Column::make('width')->title('Width'),
            Column::make('height')->title('Height'),
            Column::computed('status')->title('Status'),
            Column::computed('action')
                ->exportable(false)
                ->printable(false)
                ->width(60)
                ->addClass('text-center'),
        ];
    }
}
