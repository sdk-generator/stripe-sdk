<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\AmountDetails;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\AmountDetails\Option1\Shipping\Option1 as ShippingOption1;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\AmountDetails\Option1\Tax\Option1 as TaxOption1;

final class Option1 extends DTO
{
    public int|string $discount_amount;

    public bool $enforce_arithmetic_validation;

    /** @var string|array<array-key, mixed> */
    public string|array $line_items;

    public string|ShippingOption1 $shipping;

    public string|TaxOption1 $tax;
}
