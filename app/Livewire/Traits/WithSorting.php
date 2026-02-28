<?php

namespace App\Livewire\Traits;


trait WithSorting
{
    public function getSortParameter(): string
    {
        $sortSuffix = $this->sortBy['direction'] === 'desc' ? '-' : '';
        return $sortSuffix . $this->sortBy['column'];
    }
}
