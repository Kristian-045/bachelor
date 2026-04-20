<?php

namespace App\Livewire\Traits;

use App\Data\ActionResult;
use Flux\Flux;
use Illuminate\Support\Facades\Gate;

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
     * Determine if a row is selectable based on permissions.
     */
    public function isSelectable(mixed $item): bool
    {
        if (method_exists($item, 'trashed') && $item->trashed()) {
            return Gate::allows('restore', $item);
        }

        return Gate::allows('delete', $item);
    }

    /**
     * Hook to filter selection when updated.
     */
    public function updatedSelected(array $value): void
    {
        $modelClass = $this->bulkActionModel();
        $isSoftDeletable = in_array('Illuminate\Database\Eloquent\SoftDeletes', class_uses_recursive($modelClass));

        $query = $isSoftDeletable ? $modelClass::withTrashed() : $modelClass::query();
        $models = $query->whereIn('id', $value)->get();

        $this->selected = $models->filter(fn($m) => $this->isSelectable($m))
            ->pluck('id')
            ->map(fn($id) => (string)$id)
            ->toArray();
    }

    /**
     * Helper to get the Spatie-compatible sort string.
     */
    protected function getSortString(): string
    {
        if (!isset($this->sortBy['column'], $this->sortBy['direction'])) {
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
        $this->performBulkAction('destroy', 'bulk.success_deleted');
    }

    /**
     * Handle bulk deletion with reservations.
     */
    public function bulkDeleteWithReservations(): void
    {
        $this->performBulkAction('destroyWithReservations', 'bulk.success_deleted');
    }

    /**
     * Handle bulk restoration.
     */
    public function bulkRestore(): void
    {
        $this->performBulkAction('restore', 'bulk.success_restored');
    }

    /**
     * Generic bulk action performer.
     */
    protected function performBulkAction(string $method, string $successKey): void
    {
        $totalCount = count($this->selected);
        if ($totalCount === 0) {
            return;
        }

        $service = $this->bulkActionService();
        $modelClass = $this->bulkActionModel();
        $successCount = 0;
        $errors = [];

        foreach ($this->selected as $id) {
            $isSoftDeletable = in_array('Illuminate\Database\Eloquent\SoftDeletes', class_uses_recursive($modelClass));
            $query = $isSoftDeletable
                ? $modelClass::withTrashed()
                : $modelClass::query();

            $model = $query->find($id);

            if ($model && method_exists($service, $method)) {
                $result = $service->$method($model);
                if ($result instanceof ActionResult) {
                    if ($result->isSuccess()) {
                        $successCount++;
                    } else {
                        $errors[] = $result->message;
                    }
                } elseif ($result === true) {
                    $successCount++;
                } else {
                    $errors[] = __('Failed to process item') . ' #' . $id;
                }
            } else {
                $errors[] = __('Item not found') . ' #' . $id;
            }
        }

        if ($successCount > 0) {
            $successMessage = trans_choice($successKey, $successCount, ['count' => $successCount]);

            if ($successCount < $totalCount) {
                // Partial success
                $failedCount = $totalCount - $successCount;
                $failedMessage = trans_choice('bulk.failed_count', $failedCount, ['count' => $failedCount]);

                Flux::toast(
                    text: $successMessage . '. ' . $failedMessage . '.',
                    heading: __('bulk.partial_success'),
                    variant: 'warning',
                );
            } else {
                // Full success
                Flux::toast(
                    text: $successMessage,
                    heading: __('Success'),
                    variant: 'success',
                );
            }
            $this->selected = [];
        } else {
            // Full failure
            $uniqueErrors = array_unique($errors);
            Flux::toast(
                text: !empty($uniqueErrors) ? implode('. ', $uniqueErrors) : __('bulk.none_processed'),
                heading: __('bulk.action_failed'),
                variant: 'danger',
            );
        }
    }
}
