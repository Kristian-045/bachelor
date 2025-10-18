<?php

namespace App\Data;

class ActionResult
{
    public function __construct(
        public string $status,
        public ?string $message = null,
    ) {}

    public static function success(?string $message = null): self
    {
        return new self('success', $message);
    }

    public static function error(?string $message = null): self
    {
        return new self('error', $message);
    }

    public static function warning(?string $message = null): self
    {
        return new self('warning', $message);
    }

    public function toToast(): array
    {
        $styles = [
            'success' => [
                'icon' => 'o-check-circle',
                'css' => 'alert-success',
                'title' => __('Success'),
            ],
            'error' => [
                'icon' => 'o-x-circle',
                'css' => 'alert-error',
                'title' => __('Error'),
            ],
            'warning' => [
                'icon' => 'o-exclamation-triangle',
                'css' => 'alert-warning',
                'title' => __('Warning'),
            ],
            'info' => [
                'icon' => 'o-information-circle',
                'css' => 'alert-info',
                'title' => __('Info'),
            ],
        ];

        $preset = $styles[$this->status] ?? $styles['info'];

        return [
            'type' => $this->status,
            'title' => $this->message,
            'icon' => $preset['icon'],
            'css' => $preset['css'],
        ];
    }
}
