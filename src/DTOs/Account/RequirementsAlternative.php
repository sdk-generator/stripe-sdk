<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Account;

/**
 * AccountRequirementsAlternative
 */
final class RequirementsAlternative extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'alternative_fields_due',
        'original_fields_due',
    ];

    /**
     * Fields that can be provided to resolve all fields in `original_fields_due`.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $alternative_fields_due;
    /**
     * Fields that are due and can be resolved by providing all fields in `alternative_fields_due`.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $original_fields_due;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'alternative_fields_due' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \StripeSDK\Collections\StringMaxLength5000Array::class, 'string')) !== null ? $this->alternative_fields_due = $list : parent::assignMember($name, $value),
            'original_fields_due' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \StripeSDK\Collections\StringMaxLength5000Array::class, 'string')) !== null ? $this->original_fields_due = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
