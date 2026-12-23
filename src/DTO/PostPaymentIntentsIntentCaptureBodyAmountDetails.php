<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostPaymentIntentsIntentCaptureBodyAmountDetailsLineItems;

final class PostPaymentIntentsIntentCaptureBodyAmountDetails extends DTO
{
    public int|string $discount_amount;

    public bool $enforce_arithmetic_validation;

    public PostPaymentIntentsIntentCaptureBodyAmountDetailsLineItems|string $line_items;

    public string|PostPaymentIntentsIntentCaptureBodyAmountDetailsShippingOption1 $shipping;

    public string|PostPaymentIntentsIntentCaptureBodyAmountDetailsTaxOption1 $tax;
}
