<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\BankAccountDTO24Variant1;

/**
 * payment_method_options_param
 */
final class DTO24Variant1DTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Enums\BankAccountDTO24Variant1\BankAccountDTO24Variant1NetworkEnum $network;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'network' => is_string($value) ? $this->network = \StripeSDK\Enums\BankAccountDTO24Variant1\BankAccountDTO24Variant1NetworkEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
