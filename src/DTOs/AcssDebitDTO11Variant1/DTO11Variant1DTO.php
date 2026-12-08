<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\AcssDebitDTO11Variant1;

/**
 * invoice_payment_method_options_param
 */
final class DTO11Variant1DTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\AcssDebitDTO11Variant1\MandateOptionsDTO $mandate_options;
    public \StripeSDK\Enums\AcssDebitDTO11Variant1\VerificationMethodEnum $verification_method;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'verification_method' => is_string($value) ? $this->verification_method = \StripeSDK\Enums\AcssDebitDTO11Variant1\VerificationMethodEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
