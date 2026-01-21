<?php

namespace App\Data;

class ServiceResult
{
    public function __construct(
        public ServiceStatus $status,
        public ?string $message = null,
        public mixed $data = null,
        public ?int $code = null
    ) {}

    public static function success(mixed $data = null, ?string $message = null): self {
        return new self(ServiceStatus::SUCCESS, $message, $data);
    }

    public static function warning(?string $message = null, mixed $data = null): self {
        return new self(ServiceStatus::WARNING, $message, $data);
    }

    public static function error(?string $message = null, ?int $code = null, mixed $data = null): self {
        return new self(ServiceStatus::ERROR, $message, $data, $code);
    }

    public function toApiResponse(): array {
        return [
            'status' => $this->status->value,
            'message' => $this->message,
            'data' => $this->data,
            'code' => $this->code
        ];
    }

    public function toToast(): array {
        $styles = [
            ServiceStatus::SUCCESS->value => ['icon' => 'o-check-circle', 'css' => 'alert-success', 'title' => __('Success')],
            ServiceStatus::WARNING->value => ['icon' => 'o-exclamation-triangle', 'css' => 'alert-warning', 'title' => __('Warning')],
            ServiceStatus::ERROR->value   => ['icon' => 'o-x-circle', 'css' => 'alert-error', 'title' => __('Error')],
        ];

        $preset = $styles[$this->status->value] ?? $styles[ServiceStatus::SUCCESS->value];

        return [
            'type' => $this->status->value,
            'title' => $this->message ?? $preset['title'],
            'icon' => $preset['icon'],
            'css' => $preset['css'],
        ];
    }
}
