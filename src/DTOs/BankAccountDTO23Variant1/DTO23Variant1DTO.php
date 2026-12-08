<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\BankAccountDTO23Variant1;

/**
 * payment_method_options_param
 */
final class DTO23Variant1DTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Enums\BankAccountDTO23Variant1\BankAccountDTO23Variant1NetworkEnum $network;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'network' => is_string($value) ? $this->network = \StripeSDK\Enums\BankAccountDTO23Variant1\BankAccountDTO23Variant1NetworkEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
