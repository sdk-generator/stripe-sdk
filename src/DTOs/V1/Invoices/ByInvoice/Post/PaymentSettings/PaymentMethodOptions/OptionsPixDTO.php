<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\ByInvoice\Post\PaymentSettings\PaymentMethodOptions;

/**
 * invoice_payment_method_options_param
 */
final class OptionsPixDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Enums\AmountIncludesIofEnum $amount_includes_iof;
    public int $expires_after_seconds;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'amount_includes_iof' => is_string($value) ? $this->amount_includes_iof = \StripeSDK\Enums\AmountIncludesIofEnum::from($value) : parent::assignMember($name, $value),
            'expires_after_seconds' => is_int($value) ? $this->expires_after_seconds = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
