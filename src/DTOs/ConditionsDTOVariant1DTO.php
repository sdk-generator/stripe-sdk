<?php

declare(strict_types=1);

namespace StripeSDK\DTOs;

/**
 * schedule_update_at_period_end_condition_param
 */
final class ConditionsDTOVariant1DTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    public \StripeSDK\Enums\EndConditionsDTOVariant1Item\EndConditionsDTOVariant1ItemTypeEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'type' => is_string($value) ? $this->type = \StripeSDK\Enums\EndConditionsDTOVariant1Item\EndConditionsDTOVariant1ItemTypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
