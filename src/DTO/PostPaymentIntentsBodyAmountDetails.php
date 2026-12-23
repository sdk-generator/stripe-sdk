<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostPaymentIntentsBodyAmountDetailsLineItems;

final class PostPaymentIntentsBodyAmountDetails extends DTO
{
    public int|string $discount_amount;

    public bool $enforce_arithmetic_validation;

    public PostPaymentIntentsBodyAmountDetailsLineItems|string $line_items;

    public string|PostPaymentIntentsBodyAmountDetailsShippingOption1 $shipping;

    public string|PostPaymentIntentsBodyAmountDetailsTaxOption1 $tax;
}
