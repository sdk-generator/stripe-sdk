<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\OptionsPixDTO8Variant1;

/**
 * subscription_payment_method_options_param
 */
final class DTO8Variant1DTO extends \SDKGenerator\Runtime\DTO
{
    public int $expires_after_seconds;
    public \StripeSDK\DTOs\OptionsPixDTO8Variant1\MandateOptionsDTO $mandate_options;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'expires_after_seconds' => is_int($value) ? $this->expires_after_seconds = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
