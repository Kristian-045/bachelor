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
    public array $sortBy = ['column' => 'created_at', 'direction' => 'desc'];

    public function mount($filter): void
    {
        $this->headers = [
            ['key' => 'name', 'label' => __('Name')],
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
        with-pagination
    />
</div>
