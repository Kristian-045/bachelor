<?php

namespace App\Livewire\Traits;

use App\Data\ActionResult;

trait HasBulkActions
{
    /**
     * The array of selected IDs.
     */
    public array $selected = [];

    /**
     * Resolve the service that handles the actions.
     */
    abstract protected function bulkActionService(): object;

    /**
     * Resolve the model class.
     */
    abstract protected function bulkActionModel(): string;

    /**
     * Helper to get the Spatie-compatible sort string.
     */
    protected function getSortString(): string
    {
        if (!isset($this->sortBy['column']) || !isset($this->sortBy['direction'])) {
            return '';
        }

        return ($this->sortBy['direction'] === 'desc' ? '-' : '') . $this->sortBy['column'];
    }

    /**
     * Helper to prepare query parameters with sorting.
     */
    protected function getQueryParams(): array
    {
        $params = $this->filter;
        $params['sort'] = $this->getSortString();
        return $params;
    }

    /**
     * Handle bulk deletion.
     */
    public function bulkDelete(): void
    {
        $this->performBulkAction('destroy', __('Selected items deleted successfully'));
    }

    /**
     * Handle bulk deletion with reservations.
     */
    public function bulkDeleteWithReservations(): void
    {
        $this->performBulkAction('destroyWithReservations', __('Selected items deleted successfully'));
    }

    /**
     * Handle bulk restoration.
     */
    public function bulkRestore(): void
    {
        $this->performBulkAction('restore', __('Selected items restored successfully'));
    }

    /**
     * Generic bulk action performer.
     */
    protected function performBulkAction(string $method, string $defaultSuccessMessage): void
    {
        $count = count($this->selected);
        if ($count === 0) {
            return;
        }

        $service = $this->bulkActionService();
        $modelClass = $this->bulkActionModel();
        $successCount = 0;

        foreach ($this->selected as $id) {
            $isSoftDeletable = in_array('Illuminate\Database\Eloquent\SoftDeletes', class_uses_recursive($modelClass));
            $query = $isSoftDeletable
                ? $modelClass::withTrashed()
                : $modelClass::query();

            $model = $query->find($id);

            if ($model && method_exists($service, $method)) {
                $result = $service->$method($model);
                if ($result instanceof ActionResult && $result->isSuccess()) {
                    $successCount++;
                } elseif ($result === true) {
                    $successCount++;
                }
            }
        }

        if ($successCount > 0) {
            if (method_exists($this, 'success')) {
                $this->success($defaultSuccessMessage);
            } elseif (method_exists($this, 'toast')) {
                $this->toast(
                    type: 'success',
                    title: $successCount . ' ' . ($successCount === 1 ? __('item') : __('items')),
                    description: $defaultSuccessMessage,
                );
            }
            $this->selected = [];
        }
    }
}
