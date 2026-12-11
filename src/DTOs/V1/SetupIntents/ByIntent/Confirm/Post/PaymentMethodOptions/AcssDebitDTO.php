<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions;

/**
 * setup_intent_payment_method_options_param
 */
final class AcssDebitDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Enums\CurrencyEnum $currency;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions\AcssDebit\MandateOptionsDTO $mandate_options;
    public \StripeSDK\Enums\VerificationMethod\DebitPaymentMethodOptionsEnum $verification_method;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'currency' => is_string($value) ? $this->currency = \StripeSDK\Enums\CurrencyEnum::from($value) : parent::assignMember($name, $value),
            'verification_method' => is_string($value) ? $this->verification_method = \StripeSDK\Enums\VerificationMethod\DebitPaymentMethodOptionsEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
