<?php

namespace App\Livewire;

use App\Models\Group;
use App\Models\GroupUser;
use App\Models\Role;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Builder;
use PowerComponents\LivewirePowerGrid\Button;
use PowerComponents\LivewirePowerGrid\Column;
use PowerComponents\LivewirePowerGrid\Facades\Filter;
use PowerComponents\LivewirePowerGrid\Facades\PowerGrid;
use PowerComponents\LivewirePowerGrid\PowerGridFields;
use PowerComponents\LivewirePowerGrid\PowerGridComponent;

final class GroupUserTable extends PowerGridComponent
{
    public string $tableName = 'group-user-table-zuyl41-table';
    public Group $group;

    public function setUp(): array
    {
        $this->authorize('manage_users',$this->group);
        $this->showCheckBox();

        return [
            PowerGrid::header(),
            PowerGrid::footer()
                ->showPerPage()
                ->showRecordCount(),
        ];
    }

    public function datasource(): Builder
    {

        return GroupUser::query()
            ->where('group_id', $this->group->id)
            ->with(['user', 'role']);
    }

    public function relationSearch(): array
    {
        return [
            'user' => [
                'name',
                'email',
            ],
            'role' => [
                'name',
            ],
        ];
    }

    public function fields(): PowerGridFields
    {
        return PowerGrid::fields()
            ->add('id')
            ->add('user_name', fn(GroupUser $model) => $model->user->name)
            ->add('user_email', fn(GroupUser $model) => $model->user->email)
            ->add('role_name', fn(GroupUser $model) => $model->role->name)
            ->add('group_id', fn(GroupUser $model) => $model->group_id);
    }

    public function columns(): array
    {
        $roles = Role::pluck('name', 'id')->toArray();
        return [
            Column::make('User', 'user_name', 'user.name')
                ->searchable()
                ->sortable(),
            Column::make('Email', 'user_email', 'user.email')
                ->searchable()
                ->sortable(),
            Column::make('Role', 'role_name', 'role.name')
                ->searchable()
                ->sortable()
                ->editOnClick(),
        ];
    }

    public function onUpdatedEditable(string|int $id, string $field, string $value): void
    {
//        dd(['id' => $id, 'field' => $field, 'value' => $value]);
        GroupUser::find($id)->update([
            'role_id' => e($value),
        ]);
    }
    public function filters(): array
    {
        return [
            Filter::inputText('user_name')
                ->filterRelation('user', 'name')
                ->operators(['contains']),
            Filter::inputText('user_email')
                ->filterRelation('user', 'email')
                ->operators(['contains']),
        ];
    }

    #[\Livewire\Attributes\On('edit')]
    public function edit($rowId): void
    {
        $this->js('alert(' . $rowId . ')');
    }

}
