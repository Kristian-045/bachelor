<?php

use App\Data\FormSectionEnum;
use App\Data\FormSectionLayoutEnum;
use App\Data\ReservationType;
use App\Form\FormSection;
use App\Form\Inputs\Select;
use App\Form\Inputs\TextInput;
use App\Http\Requests\ReservationRequest;
use App\Livewire\Traits\HasForm;
use App\Models\Guest;
use App\Models\Reservation;
use App\Models\SportField;
use App\Models\User;
use App\Services\GuestService;
use App\Services\ReservationService;
use App\Services\TimeService;
use Carbon\Carbon;
use Livewire\Volt\Component;
use Mary\Traits\Toast;

new class extends Component {
    use Toast, HasForm;

    public array $formData = [];

    public function mount(?Reservation $reservation = null,
                          ?array       $default_values = []): void
    {
        $this->formData['select'] = ReservationType::options()[0];
    }


    public function fields(): array
    {
        return [
            Select::make('formData.type', 'type')->options(ReservationType::options())
                ->option_label('label')
                ->option_value('value')
                ->conditionalFields(ReservationType::Unavailability->name, [
                    TextInput::make('vip_code'),
                ]),
        TextInput::make('test')
        ];
    }


    public function save()
    {

    }

}
?>

<div class="box-padding">
    <form wire:submit="save">
        <x-form.section :section="$this->createMainSection(
            fields: $this->fields(),
            heading:__('Create reservation'),
            button_text:__('Create')
        )"/>
    </form>
</div>
