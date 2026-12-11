<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions;

/**
 * payment_intent_payment_method_options_param
 */
final class OptionsSwishDTO extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'reference' => [
            'maxLength' => 5000,
        ],
    ];

    public string|\SDKGenerator\Runtime\Clear $reference {
        set {
            $this->assigning('reference', $value);
            $this->reference = $value;
        }
    }
    public \StripeSDK\Enums\SetupFutureUsage\AffirmPaymentMethodOptionsEnum $setup_future_usage;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'reference' => $value === '' ? $this->reference = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->reference = $value : parent::assignMember($name, $value)),
            'setup_future_usage' => is_string($value) ? $this->setup_future_usage = \StripeSDK\Enums\SetupFutureUsage\AffirmPaymentMethodOptionsEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
