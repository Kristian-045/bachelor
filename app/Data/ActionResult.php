<?php

namespace App\Data;

class ActionResult
{
    public function __construct(
        public string $status,
        public ?string $message = null,
        public mixed $data = null,
        public ?string $redirect = null,
    ) {}

    /* ---------- Factory methods ---------- */

    public static function success(
        ?string $message = null,
        mixed $data = null
    ): self {
        return new self('success', $message, $data);
    }

    public static function error(
        ?string $message = null,
        mixed $data = null
    ): self {
        return new self('error', $message, $data);
    }

    public static function warning(
        ?string $message = null,
        mixed $data = null
    ): self {
        return new self('warning', $message, $data);
    }

    /* ---------- Helpers ---------- */

    public function withData(mixed $data): self
    {
        $this->data = $data;
        return $this;
    }

    public function redirectTo(string $redirectUrl): self
    {
        $this->redirect = $redirectUrl;
        return $this;
    }

    /* ---------- Presentation ---------- */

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

        $toast = [
            'type' => $this->status,
            'title' => $this->message,
            'icon' => $preset['icon'],
            'css' => $preset['css'],
        ];

        if ($this->redirect) {
            $toast['redirectTo'] = $this->redirect;
        }

        return $toast;
    }
}
