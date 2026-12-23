<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Capture\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostPaymentIntentsIntentCaptureBodyAmountDetailsLineItems;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Capture\Post\AmountDetails\Shipping\Option1;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Capture\Post\AmountDetails\Tax\Option1 as Option12;

final class AmountDetails extends DTO
{
    public int|string $discount_amount;

    public bool $enforce_arithmetic_validation;

    public PostPaymentIntentsIntentCaptureBodyAmountDetailsLineItems|string $line_items;

    public string|Option1 $shipping;

    public string|Option12 $tax;
}
