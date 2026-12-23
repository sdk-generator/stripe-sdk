<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\AmountDetails;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\AmountDetails\Option1\Shipping\Option1 as Option12;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\AmountDetails\Option1\Tax\Option1 as Option13;

final class Option1 extends DTO
{
    public int|string $discount_amount;

    public bool $enforce_arithmetic_validation;

    /** @var string|array<array-key, mixed> */
    public string|array $line_items;

    public string|Option12 $shipping;

    public string|Option13 $tax;
}
