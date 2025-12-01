<?php

use Illuminate\Database\Eloquent\Model;
use Livewire\Volt\Component;

new class extends Component {

    public Model $model ;

    public function mount(Model $model)
    {
    }
}
?>

<div class="pt-3 grid gap-y-1">
    <flux:heading class="text-[20px]">{{__('Contact person')}}</flux:heading>
    <flux:heading>{{__('Name')}}: {{$model->contact_information['name'] ?? '-'}}</flux:heading>
    <flux:heading class="break-all">{{__('Email')}}: {{$model->contact_information['email'] ?? '-'}}</flux:heading>
    <flux:heading>{{__('Phone number')}}: {{$model->contact_information['phone'] ?? '-'}}</flux:heading>
</div>
