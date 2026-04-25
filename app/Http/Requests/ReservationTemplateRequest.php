<?php

namespace App\Http\Requests;

use App\Data\ReservationType;
use App\Http\Requests\Validators\ValidateTemplateOpeningHours;
use App\Models\Group;
use App\Models\Guest;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReservationTemplateRequest extends FormRequest
{
    private ?int $updatingId = null;

    public function setUpdatingId(?int $id): void
    {
        $this->updatingId = $id;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('reserver_type')) {
            $type = $this->reserver_type;
            if (! str_contains($type, '\\')) {
                $type = "App\\Models\\$type";
            }
            $map = [
                'app\models\user' => User::class,
                'app\models\group' => Group::class,
                'app\models\guest' => Guest::class,
            ];
            $normalized = $map[strtolower($type)] ?? $type;

            $this->merge([
                'reserver_type' => $normalized,
            ]);
        }
    }

    public function rules(): array
    {
        $isUpdate = $this->updatingId !== null;
        $required = $isUpdate ? 'sometimes' : 'required';

        return [
            // template data
            'title' => ['nullable', 'string', 'max:50'],
            'from_date' => ['nullable', 'date', 'after_or_equal:today'],
            'until_date' => ['nullable', 'date', 'after_or_equal:from_date'],
            'days_of_week' => [$required, 'array', 'min:1'],
            'days_of_week.*' => ['integer', 'between:0,6', 'distinct'],
            'reserver_id' => [
                $required,
                'integer',
                Rule::when(
                    in_array($this->reserver_type, [User::class, Group::class, Guest::class]),
                    function () {
                        return Rule::exists($this->reserver_type, 'id');
                    }
                ),
            ],
            'reserver_type' => [$required, 'string', function ($attribute, $value, $fail) {
                $allowed = [User::class, Group::class, Guest::class];
                if (!in_array($value, $allowed)) {
                    $fail(__('validation.exists', ['attribute' => $attribute]));
                }
            }],
            'start_time' => [$required, 'date_format:H:i'],
            'end_time' => [$required, 'date_format:H:i', 'after:start_time'],
            'sport_field_id' => [$required, 'integer', 'exists:sport_fields,id'],
            'type' => [$required, Rule::enum(ReservationType::class)],
            'type_data' => ['nullable', 'array'],
        ];
    }

    public function messages(): array
    {
        return [
            'reserver_id.required' => __('validation.required', ['attribute' => __('Reserver')]),
            'reserver_type.required' => __('validation.required', ['attribute' => __('Reserver')]),
        ];
    }

    public function validationAttributes(): array
    {
        return [
            // template
            'title' => __('title'),
            'from_date' => __('from date'),
            'until_date' => __('until date'),
            'days_of_week' => __('days of week'),
            'is_active' => __('active'),
            // base
            'sport_field_id' => __('sport field'),
            'start_time' => __('start time'),
            'end_time' => __('end time'),
            'notes' => __('notes'),
            'reserver' => __('reserver'),
            'reserver_id' => __('reserver'),
            'reserver_type' => __('reserver type'),
            'type' => __('reservation type'),
        ];
    }

    public function after(): array
    {
        // Skip opening hours check on update since time fields aren't changed in the service
        if ($this->updatingId !== null ) {
            return [];
        }

        return [
            new ValidateTemplateOpeningHours,
        ];
    }
}
