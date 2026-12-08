<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\TransferDataDTO3Variant1;

/**
 * transfer_data_update_params
 */
final class DTO3Variant1DTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'destination',
    ];

    public \StripeSDK\DTOs\TransferDataDTO3Variant1\TransferDataDTO3Variant1AmountDTO $amount;
    public string $destination;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'destination' => is_string($value) ? $this->destination = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
