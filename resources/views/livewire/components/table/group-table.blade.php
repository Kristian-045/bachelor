<?php

use App\Queries\GroupQuery;
use App\Queries\ReservationQuery;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Volt\Component;
use Livewire\WithPagination;

new class extends Component {
    use WithPagination;

    public array $filter = [];
    public array $headers = [];
    public array $sortBy = ['column' => 'name', 'direction' => 'desc'];

    public function mount($filter): void
    {
        $this->headers = [
            ['key' => 'name', 'label' => __('Name')],
            ['key'=>'contact_information.name','label'=> __('Contact person'), 'sortable' => false]
        ];
    }

    public function with(): array
    {
        return [
            'query' => (new GroupQuery())
                ->query($this->filter)
                ->orderBy(...array_values($this->sortBy))
                ->paginate(
                    perPage: 7,
                    pageName: 'group-page'
                )
        ];
    }
}
?>
<div>
    <x-mary-table
        :headers="$headers"
        :sort-by="$sortBy"
        :rows="$query"
        show-empty-text
        :empty-text="__('No records found').'.'"
        with-pagination>

        @scope('actions', $group)
        <flux:dropdown>
            <x-mary-button icon="o-ellipsis-horizontal" class="btn-sm"></x-mary-button>
            <flux:menu>
                <flux:menu.item :href="route('group.view',$group)"
                                icon="eye">{{__('View')}}</flux:menu.item>
            </flux:menu>
        </flux:dropdown>
        @endscope

    </x-mary-table>

</div>
