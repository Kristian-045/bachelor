<?php

use App\Models\SportField;
use App\Services\SportFieldService;
use Livewire\Attributes\On;
use Livewire\Volt\Component;
use Mary\Traits\Toast;

new class extends Component {
    use Toast;

    public SportField $sportField;

    public function mount(SportField $sportField): void
    {
    }

    #[On('delete-sport-field')]
    public function delete(SportFieldService $service): void
    {
        $result = $service->destroy($this->sportField);
        $result->redirectTo(route('sport-field.view-all'));
        $this->toast(...$result->toToast());
    }
}
?>
<div>
    <livewire:components.universal.confirm-action
        event="delete-sport-field"
        :title="__('Delete sport field')"
        :text="__('Do you really want to delete this sport field?')"
        :button-label="__('Delete sport field')"
    />
</div>
