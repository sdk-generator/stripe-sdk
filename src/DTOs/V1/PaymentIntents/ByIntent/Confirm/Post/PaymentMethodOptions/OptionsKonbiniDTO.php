<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions;

/**
 * payment_method_options_param
 */
final class OptionsKonbiniDTO extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'confirmation_number' => [
            'maxLength' => 11,
        ],
        'product_description' => [
            'maxLength' => 22,
        ],
    ];

    public string|\SDKGenerator\Runtime\Clear $confirmation_number {
        set {
            $this->assigning('confirmation_number', $value);
            $this->confirmation_number = $value;
        }
    }
    public int|\SDKGenerator\Runtime\Clear $expires_after_days;
    /**
     * Format: unix-time
     */
    public int|\SDKGenerator\Runtime\Clear $expires_at;
    public string|\SDKGenerator\Runtime\Clear $product_description {
        set {
            $this->assigning('product_description', $value);
            $this->product_description = $value;
        }
    }
    public \StripeSDK\Enums\SetupFutureUsage\AffirmPaymentMethodOptionsEnum $setup_future_usage;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'confirmation_number' => $value === '' ? $this->confirmation_number = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->confirmation_number = $value : parent::assignMember($name, $value)),
            'expires_after_days' => $value === '' ? $this->expires_after_days = \SDKGenerator\Runtime\Clear::Value : (is_int($value) ? $this->expires_after_days = $value : parent::assignMember($name, $value)),
            'expires_at' => $value === '' ? $this->expires_at = \SDKGenerator\Runtime\Clear::Value : (is_int($value) ? $this->expires_at = $value : parent::assignMember($name, $value)),
            'product_description' => $value === '' ? $this->product_description = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->product_description = $value : parent::assignMember($name, $value)),
            'setup_future_usage' => is_string($value) ? $this->setup_future_usage = \StripeSDK\Enums\SetupFutureUsage\AffirmPaymentMethodOptionsEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
