<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions;

/**
 * payment_method_options_param
 */
final class AcssDebitDTO extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'target_date' => [
            'maxLength' => 5000,
        ],
    ];

    public \StripeSDK\Enums\CurrencyEnum $currency;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\AcssDebit\MandateOptionsDTO $mandate_options;
    public \StripeSDK\Enums\SetupFutureUsage\DebitPaymentMethodOptionsEnum $setup_future_usage;
    public string $target_date {
        set {
            $this->assigning('target_date', $value);
            $this->target_date = $value;
        }
    }
    public \StripeSDK\Enums\VerificationMethod\DebitPaymentMethodOptionsEnum $verification_method;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'currency' => is_string($value) ? $this->currency = \StripeSDK\Enums\CurrencyEnum::from($value) : parent::assignMember($name, $value),
            'setup_future_usage' => is_string($value) ? $this->setup_future_usage = \StripeSDK\Enums\SetupFutureUsage\DebitPaymentMethodOptionsEnum::from($value) : parent::assignMember($name, $value),
            'target_date' => is_string($value) ? $this->target_date = $value : parent::assignMember($name, $value),
            'verification_method' => is_string($value) ? $this->verification_method = \StripeSDK\Enums\VerificationMethod\DebitPaymentMethodOptionsEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
