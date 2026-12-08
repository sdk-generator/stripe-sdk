<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\CustomFieldsDTO9Variant1Item;

/**
 * custom_field_dropdown_param
 */
final class CustomFieldsDTO9Variant1ItemDropdownDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'options',
    ];

    protected const array VALIDATION = [
        'default_value' => [
            'maxLength' => 100,
        ],
    ];

    public string $default_value {
        set {
            $this->assigning('default_value', $value);
            $this->default_value = $value;
        }
    }
    public \StripeSDK\Collections\CustomFieldsDTO9Variant1Item\Dropdown\DropdownOptionsCollection $options;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'default_value' => is_string($value) ? $this->default_value = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
