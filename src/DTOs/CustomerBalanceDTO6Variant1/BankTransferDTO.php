<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\CustomerBalanceDTO6Variant1;

/**
 * bank_transfer_param
 */
final class BankTransferDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    public \StripeSDK\DTOs\CustomerBalanceDTO6Variant1\BankTransfer\BankTransferDTO $eu_bank_transfer;
    public \StripeSDK\Collections\CustomerBalanceDTO6Variant1\BankTransfer\AddressTypesCollection $requested_address_types;
    public \StripeSDK\Enums\CustomerBalanceDTO6Variant1\BankTransfer\TransferTypeEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'type' => is_string($value) ? $this->type = \StripeSDK\Enums\CustomerBalanceDTO6Variant1\BankTransfer\TransferTypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
