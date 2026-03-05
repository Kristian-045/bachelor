<?php

namespace App\Http\Requests;

use App\Data\ReservationType;
use App\Http\Requests\Rules\StartTimeAfterNow;
use App\Http\Requests\Traits\HasReservationValidation;
use App\Http\Requests\Validators\ValidateFutureReservationLimit;
use App\Http\Requests\Validators\ValidateMinMaxReservationDuration;
use App\Http\Requests\Validators\ValidateOpeningHours;
use App\Http\Requests\Validators\ValidateTimeAvailable;
use App\Models\Group;
use App\Models\Guest;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class UnavailabilityRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'reason'=>'nullable|string',
        ];
    }

    public function validationAttributes(): array
    {
        return [
            'reason'=>__('reason'),
        ];
    }

    public function after(): array
    {
        return [
        ];
    }
}
