<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\AmountDetailsDTO2Variant1;

/**
 * amount_details_param
 */
final class DTO2Variant1DTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\AmountDetailsDTO2Variant1\DiscountAmountDTO $discount_amount;
    public bool $enforce_arithmetic_validation;
    public \StripeSDK\DTOs\AmountDetailsDTO2Variant1\LineItemsDTO $line_items;
    public \StripeSDK\DTOs\AmountDetailsDTO2Variant1\AmountDetailsDTO2Variant1ShippingDTO $shipping;
    public \StripeSDK\DTOs\AmountDetailsDTO2Variant1\AmountDetailsDTO2Variant1TaxDTO $tax;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'enforce_arithmetic_validation' => is_bool($value) ? $this->enforce_arithmetic_validation = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
