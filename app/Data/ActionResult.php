<?php

namespace App\Data;

class ActionResult
{
    public const SUCCESS = 'success';
    public const ERROR = 'error';
    public const WARNING = 'warning';

    public function __construct(
        public string  $status,
        public ?string $message = null,
        public mixed   $data = null,
        public ?string $redirect = null,
    )
    {
    }

    /* ---------- Factory methods ---------- */

    public static function success(
        ?string $message = null,
        mixed   $data = null
    ): self
    {
        return new self(self::SUCCESS, $message, $data);
    }

    public static function error(
        ?string $message = null,
        mixed   $data = null
    ): self
    {
        return new self(self::ERROR, $message, $data);
    }

    public static function warning(
        ?string $message = null,
        mixed   $data = null
    ): self
    {
        return new self(self::WARNING, $message, $data);
    }


    /* ---------- Status check---------- */


    public function isSuccess(): bool
    {
        return $this->status === self::SUCCESS;
    }

    public function isError(): bool
    {
        return $this->status === self::ERROR;
    }

    public function isWarning(): bool
    {
        return $this->status === self::WARNING;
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
                'timeout' => 3000,
            ],
            'error' => [
                'icon' => 'o-x-circle',
                'css' => 'alert-error',
                'title' => __('Error'),
                'timeout' => 6000,
            ],
            'warning' => [
                'icon' => 'o-exclamation-triangle',
                'css' => 'alert-warning',
                'title' => __('Warning'),
                'timeout' => 6000,
            ],
            'info' => [
                'icon' => 'o-information-circle',
                'css' => 'alert-info',
                'title' => __('Info'),
                'timeout' => 3000,
            ],
        ];

        $preset = $styles[$this->status] ?? $styles['info'];

        $toast = [
            'type' => $this->status,
            'title' => $this->message,
            'icon' => $preset['icon'],
            'css' => $preset['css'],
            'timeout' => $preset['timeout'],
        ];

        if ($this->redirect) {
            $toast['redirectTo'] = $this->redirect;
        }

        return $toast;
    }
}
