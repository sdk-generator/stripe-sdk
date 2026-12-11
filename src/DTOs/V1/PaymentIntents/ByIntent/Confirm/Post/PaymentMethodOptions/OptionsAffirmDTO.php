<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions;

/**
 * payment_method_options_param
 */
final class OptionsAffirmDTO extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'preferred_locale' => [
            'maxLength' => 30,
        ],
    ];

    public \StripeSDK\Enums\CaptureMethod\OptionsPaypalEnum $capture_method;
    public string $preferred_locale {
        set {
            $this->assigning('preferred_locale', $value);
            $this->preferred_locale = $value;
        }
    }
    public \StripeSDK\Enums\SetupFutureUsage\AffirmPaymentMethodOptionsEnum $setup_future_usage;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'capture_method' => is_string($value) ? $this->capture_method = \StripeSDK\Enums\CaptureMethod\OptionsPaypalEnum::from($value) : parent::assignMember($name, $value),
            'preferred_locale' => is_string($value) ? $this->preferred_locale = $value : parent::assignMember($name, $value),
            'setup_future_usage' => is_string($value) ? $this->setup_future_usage = \StripeSDK\Enums\SetupFutureUsage\AffirmPaymentMethodOptionsEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
