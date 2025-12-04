<?php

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
            ['key' => 'sport_field_name', 'label' => __('Sport field')],
            ['key' => 'date', 'label' => __('Date'),'sortBy' => 'start_time'],
            ['key' => 'start_time_only', 'label' => __('Start time'), 'sortable'=>false],
            ['key' => 'end_time_only', 'label' => __('End time'), 'sortable'=>false],

        ];
    }

    public function with(): array
    {
        return [
            'query' => (new ReservationQuery())
                ->query($this->filter)
                ->orderBy(...array_values($this->sortBy))
                ->withAggregate('sportField', 'name')
                ->paginate(
                    perPage: 7,
                    pageName: 'reservation-page'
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
        with-pagination
    />
</div>
