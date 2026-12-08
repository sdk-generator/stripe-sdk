<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\CustomFieldsDTO9Variant1Item;

/**
 * custom_field_param
 */
final class DTO9Variant1DTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'key',
        'label',
        'type',
    ];

    protected const array VALIDATION = [
        'key' => [
            'maxLength' => 200,
        ],
    ];

    public \StripeSDK\DTOs\CustomFieldsDTO9Variant1Item\CustomFieldsDTO9Variant1ItemDropdownDTO $dropdown;
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    public \StripeSDK\DTOs\CustomFieldsDTO9Variant1Item\CustomFieldsDTO9Variant1ItemLabelDTO $label;
    public \StripeSDK\DTOs\CustomFieldsDTO9Variant1Item\CustomFieldsDTO9Variant1ItemNumericDTO $numeric;
    public bool $optional;
    public \StripeSDK\DTOs\CustomFieldsDTO9Variant1Item\CustomFieldsDTO9Variant1ItemTextDTO $text;
    public \StripeSDK\Enums\CustomFieldsDTO9Variant1Item\CustomFieldsDTO9Variant1ItemTypeEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'optional' => is_bool($value) ? $this->optional = $value : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \StripeSDK\Enums\CustomFieldsDTO9Variant1Item\CustomFieldsDTO9Variant1ItemTypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
