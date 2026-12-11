<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\IncrementAuthorization\Post;

/**
 * amount_details_param
 *
 * Provides industry-specific information about the amount.
 */
final class AmountDetailsDTO extends \SDKGenerator\Runtime\DTO
{
    public int|\SDKGenerator\Runtime\Clear $discount_amount;
    public bool $enforce_arithmetic_validation;
    public \StripeSDK\Collections\V1\PaymentIntents\ByIntent\IncrementAuthorization\Post\AmountDetails\LineItemsArray|\SDKGenerator\Runtime\Clear $line_items;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\IncrementAuthorization\Post\AmountDetails\DetailsShippingDTO|\SDKGenerator\Runtime\Clear $shipping;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\IncrementAuthorization\Post\AmountDetails\DetailsTaxDTO|\SDKGenerator\Runtime\Clear $tax;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'discount_amount' => $value === '' ? $this->discount_amount = \SDKGenerator\Runtime\Clear::Value : (is_int($value) ? $this->discount_amount = $value : parent::assignMember($name, $value)),
            'enforce_arithmetic_validation' => is_bool($value) ? $this->enforce_arithmetic_validation = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
