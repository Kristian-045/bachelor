<?php

namespace App\Data;

use Flux\Flux;

class ActionResult
{
    public const SUCCESS = 'success';

    public const ERROR = 'error';

    public const WARNING = 'warning';

    public readonly string $status;

    public readonly ?string $message;

    public readonly mixed $data;

    public readonly ?int $httpCode;

    public function __construct(
        string $status,
        ?string $message = null,
        mixed $data = null,
        ?int $httpCode = null,
    ) {
        $this->status = $status;
        $this->message = $message;
        $this->data = $data;
        $this->httpCode = $httpCode;
    }

    /* ---------- Factory methods ---------- */

    public static function success(
        ?string $message = null,
        mixed $data = null,
        ?int $httpCode = null,
    ): self {
        return new self(self::SUCCESS, $message, $data, $httpCode);
    }

    public static function error(
        ?string $message = null,
        mixed $data = null,
        ?int $httpCode = null,
    ): self {
        return new self(self::ERROR, $message, $data, $httpCode);
    }

    public static function warning(
        ?string $message = null,
        mixed $data = null,
        ?int $httpCode = null,
    ): self {
        return new self(self::WARNING, $message, $data, $httpCode);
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
        return new self($this->status, $this->message, $data, $this->httpCode);
    }

    /* ---------- Presentation ---------- */

    public function toApiResponse(int $defaultSuccessCode = 200, mixed $resource = null, string $errorDataKey = 'errors'): \Illuminate\Http\JsonResponse|\Illuminate\Http\Resources\Json\JsonResource
    {
        if ($this->isError() || $this->isWarning()) {
            $payload = ['message' => $this->message];
            if ($this->data !== null) {
                $payload[$errorDataKey] = $this->data;
            }

            return response()->json($payload, $this->httpCode ?? 422);
        }

        if ($resource) {
            if (method_exists($resource, 'additional')) {
                return $resource->additional(['message' => $this->message]);
            }

            return response()->json([
                'message' => $this->message,
                'data' => $resource,
            ], $this->httpCode ?? $defaultSuccessCode);
        }

        $payload = ['message' => $this->message];
        if ($this->data !== null) {
            $payload['data'] = $this->data;
        }

        return response()->json($payload, $this->httpCode ?? $defaultSuccessCode);
    }

    public function dispatch(): void
    {
        $variant = match ($this->status) {
            self::WARNING => 'warning',
            self::ERROR => 'danger',
            default => 'success',
        };

        Flux::toast(
            text: $this->message ?? '',
            variant: $variant
        );
    }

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

        return $toast;
    }
}
