<?php

namespace App\Livewire\Traits;

use App\Data\ActionResult;
use Illuminate\Database\Eloquent\Model;
use Livewire\Attributes\On;

trait HasBulkDelete
{
    /**
     * The array of selected IDs.
     */
    public array $selected = [];

    /**
     * Resolve the service that handles deletion.
     */
    abstract protected function bulkDeleteService(): object;

    /**
     * Resolve the model class.
     */
    abstract protected function bulkDeleteModel(): string;

    /**
     * The event name to listen for deletion.
     */
    protected function bulkDeleteEvent(): string
    {
        return 'bulk-delete-items';
    }

    /**
     * Handle bulk deletion.
     */
    public function bulkDelete(): void
    {
        $count = count($this->selected);
        if ($count === 0) {
            return;
        }

        $service = $this->bulkDeleteService();
        $modelClass = $this->bulkDeleteModel();
        $successCount = 0;

        foreach ($this->selected as $id) {
            $model = $modelClass::find($id);
            if ($model) {
                $result = $service->destroy($model);
                if ($result instanceof ActionResult && $result->isSuccess()) {
                    $successCount++;
                } elseif ($result === true) {
                    $successCount++;
                }
            }
        }

        $this->selected = [];

        if ($successCount === $count) {
            $this->success(__('Selected items deleted successfully'));
        } elseif ($successCount > 0) {
            $this->warning(__(':count of :total items deleted', ['count' => $successCount, 'total' => $count]));
        } else {
            $this->error(__('Failed to delete selected items'));
        }
    }
}
