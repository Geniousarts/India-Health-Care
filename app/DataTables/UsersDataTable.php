<?php

namespace App\DataTables;

use Illuminate\Database\Query\Builder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\QueryDataTable;

class UsersDataTable extends CrmQueryDataTable
{
    protected string $tableName = 'users';

    protected string $dataTableName = 'users';

    protected string $permissionPrefix = 'user';

    protected array $displayColumns = ['name', 'email'];

    public function dataTable(Builder $query): QueryDataTable
    {
        return parent::dataTable($query)
            ->addColumn('image', fn ($row): string => $this->avatarColumn($row))
            ->addColumn('status', fn ($row): string => $this->statusColumn($row))
            ->addColumn('role', fn ($row): string => $this->roleColumn($row))
            ->editColumn('action', fn ($row): string => $this->actionColumn($row))
            ->rawColumns(['select', 'image', 'status', 'role', 'action'])
            ->setRowId('id');
    }

    public function query(): Builder
    {
        return parent::query()
            ->where('role', 'admin');
    }

    public function getColumns(): array
    {
        return [
            $this->getSelectableColumn(),
            Column::make('id'),
            Column::computed('image')->title('Avatar'),
            Column::make('name'),
            Column::make('email'),
            Column::computed('role')->title('User Role'),
            Column::computed('status')->title('Status'),
            Column::computed('action')
                ->exportable(false)
                ->printable(false)
                ->width(60)
                ->addClass('text-center'),
        ];
    }

    protected function selectColumns(): array
    {
        return array_values(array_unique([
            'id',
            ...$this->displayColumns,
            'photo',
            'role',
            'status',
        ]));
    }

    protected function avatarColumn(object $row): string
    {
        $hasImage = ! empty($row->photo) && file_exists(public_path($row->photo));
        $image = $hasImage ? asset($row->photo) : url('upload/no_image.jpg');

        return '<img loading="lazy" class="wd-100 rounded-circle" src="'.$image.'" alt="profile">';
    }

    protected function statusColumn(object $row): string
    {
        $badge = $row->status == 1 ? 'danger' : 'success';
        $status = $row->status == 0 ? 'Active' : 'Deactive';

        return '<button type="button"
                    onClick="statusFunction('.$row->id.', \'users\')"
                    class="shadow-none badge badge-light-'.$badge.' warning changestatus'.$row->id.' bs-tooltip"
                    data-toggle="tooltip" data-placement="top" title="Status"
                    data-original-title="Status">'.$status.'</button>';
    }

    protected function roleColumn(object $row): string
    {
        $colors = [
            'admin' => 'success',
            'user' => 'warning',
        ];
        $label = ucfirst(str_replace('_', ' ', $row->role));

        return '<span class="shadow-none badge badge-'.($colors[$row->role] ?? 'secondary').'">'.$label.'</span>';
    }

    protected function actionColumn(object $row): string
    {
        $actions = '<a href="'.route('edit.admin', $row->id).'" class="action-btn btn-edit me-2" title="Edit">
            <i data-feather="edit"></i>
        </a>';

        if ($row->id != 1) {
            return $actions.'<a href="javascript:void(0)"
                onclick="deleteFunction('.$row->id.', \'users\')"
                class="action-btn btn-edit text-danger"
                title="Delete">
                <i data-feather="trash-2"></i>
            </a>';
        }

        return $actions.'<a href="javascript:void(0)"
            class="action-btn btn-edit text-danger"
            title="Delete">
            <i data-feather="trash-2"></i>
        </a>';
    }
}
