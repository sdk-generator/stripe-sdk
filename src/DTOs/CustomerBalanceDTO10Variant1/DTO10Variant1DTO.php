<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\CustomerBalanceDTO10Variant1;

/**
 * invoice_payment_method_options_param
 */
final class DTO10Variant1DTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\CustomerBalanceDTO10Variant1\BankTransferDTO $bank_transfer;
    public string $funding_type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'funding_type' => is_string($value) ? $this->funding_type = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
