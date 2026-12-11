<?php

declare(strict_types=1);

namespace StripeSDK\DTOs;

/**
 * automatic_transfer_rule
 */
final class ValueDTOVariant1DTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'payout_method',
        'type',
    ];

    public string $payout_method;
    public int $transfer_up_to_amount;
    public \StripeSDK\Enums\Type\TransferRuleEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'payout_method' => is_string($value) ? $this->payout_method = $value : parent::assignMember($name, $value),
            'transfer_up_to_amount' => is_int($value) ? $this->transfer_up_to_amount = $value : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \StripeSDK\Enums\Type\TransferRuleEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
