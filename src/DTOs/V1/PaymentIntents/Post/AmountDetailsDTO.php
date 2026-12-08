<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\Post;

/**
 * amount_details_param
 *
 * Provides industry-specific information about the amount.
 */
final class AmountDetailsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\AmountDetails\DiscountAmountDTO $discount_amount;
    public bool $enforce_arithmetic_validation;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\AmountDetails\LineItemsDTO $line_items;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\AmountDetails\DetailsShippingDTO $shipping;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\AmountDetails\DetailsTaxDTO $tax;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'enforce_arithmetic_validation' => is_bool($value) ? $this->enforce_arithmetic_validation = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
