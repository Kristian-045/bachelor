<?php

use App\Form\FormSection;
use App\Form\Inputs\TextInput;
use App\Http\Requests\ReservationRequest;
use App\Livewire\Traits\HasReservationForm;
use App\Livewire\Traits\HasForm;
use App\Models\Guest;
use App\Models\Reservation;
use App\Models\User;
use App\Services\GuestService;
use App\Services\ReservationService;
use Carbon\Carbon;
use Livewire\Volt\Component;
use Mary\Traits\Toast;

new class extends Component {
    public array $form_data = [
        'first_name' => '',
        'last_name' => '',
    ];


    public function save()
    {
        Validator::make($this->form_data, [
            'first_name' => 'required|max:255',
            'last_name' => 'required',
//        ])->validate();
        ])->validateWithBag('form_data');
    }

}
?>

<div class="p-6 max-w-md space-y-4">


    @if ($errors->any())
        <div class="mt-2 space-y-1 text-sm text-red-600">

            @foreach ($errors->messages() as $key => $messages)
                @foreach ($messages as $message)
                    <p>
                        <strong>{{ $key }}</strong> :
                        {{ $message }}
                    </p>
                @endforeach
            @endforeach

        </div>
    @endif


    <pre>{{ print_r($errors->toArray(), true) }}</pre>

    <div>
           {{ $errors->has('form_data.first_name') }}
    </div>

    <form wire:submit.prevent="save" class="space-y-4">

        <div>
            <label class="block text-sm font-medium">First Name</label>
            <flux:input type="test"
                        wire:model="form_data.first_name"/>

        </div>

        <div>
            <label class="block text-sm font-medium">Last Name</label>
            <input
                type="text"
                wire:model="form_data.last_name"
                class="border rounded w-full p-2"
            >

            @error('form_data.last_name')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <button
            type="submit"
            class="bg-blue-600 text-white px-4 py-2 rounded"
        >
            Save
        </button>

    </form>

</div>
