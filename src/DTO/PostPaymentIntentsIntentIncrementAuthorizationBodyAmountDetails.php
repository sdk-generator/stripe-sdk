<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostPaymentIntentsIntentIncrementAuthorizationBodyAmountDetailsLineItems;

final class PostPaymentIntentsIntentIncrementAuthorizationBodyAmountDetails extends DTO
{
    public int|string $discount_amount;

    public bool $enforce_arithmetic_validation;

    public PostPaymentIntentsIntentIncrementAuthorizationBodyAmountDetailsLineItems|string $line_items;

    public string|PostPaymentIntentsIntentIncrementAuthorizationBodyAmountDetailsShippingOption1 $shipping;

    public string|PostPaymentIntentsIntentIncrementAuthorizationBodyAmountDetailsTaxOption1 $tax;
}
