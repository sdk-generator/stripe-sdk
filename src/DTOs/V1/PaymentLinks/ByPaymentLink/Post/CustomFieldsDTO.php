<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post;

/**
 * custom_field_param
 */
final class CustomFieldsDTO extends \SDKGenerator\Runtime\DTO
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

    public \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\CustomFieldsItem\FieldsItemDropdownDTO $dropdown;
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    public \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\CustomFieldsItem\FieldsItemLabelDTO $label;
    public \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\CustomFieldsItem\FieldsItemNumericDTO $numeric;
    public bool $optional;
    public \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\CustomFieldsItem\FieldsItemTextDTO $text;
    public \StripeSDK\Enums\Type\CustomFieldsEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'optional' => is_bool($value) ? $this->optional = $value : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \StripeSDK\Enums\Type\CustomFieldsEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
