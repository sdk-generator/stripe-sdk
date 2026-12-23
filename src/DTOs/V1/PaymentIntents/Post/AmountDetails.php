<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostPaymentIntentsBodyAmountDetailsLineItems;
use \StripeSDK\DTOs\V1\PaymentIntents\Post\AmountDetails\Shipping\Option1;
use \StripeSDK\DTOs\V1\PaymentIntents\Post\AmountDetails\Tax\Option1 as Option12;

final class AmountDetails extends DTO
{
    public int|string $discount_amount;

    public bool $enforce_arithmetic_validation;

    public PostPaymentIntentsBodyAmountDetailsLineItems|string $line_items;

    public string|Option1 $shipping;

    public string|Option12 $tax;
}
