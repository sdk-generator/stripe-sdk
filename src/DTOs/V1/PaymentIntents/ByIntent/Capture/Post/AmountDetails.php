<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Capture\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\V1\PaymentIntents\ByIntent\Capture\Post\AmountDetails\LineItems;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Capture\Post\AmountDetails\Shipping\Option1;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Capture\Post\AmountDetails\Tax\Option1 as TaxOption1;

final class AmountDetails extends DTO
{
    public int|string $discount_amount;

    public bool $enforce_arithmetic_validation;

    public LineItems|string $line_items;

    public string|Option1 $shipping;

    public string|TaxOption1 $tax;
}
