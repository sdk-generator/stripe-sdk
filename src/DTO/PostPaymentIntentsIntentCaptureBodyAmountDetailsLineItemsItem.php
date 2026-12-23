<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PostPaymentIntentsIntentCaptureBodyAmountDetailsLineItemsItem extends DTO
{
    public int $discount_amount;

    public PostPaymentIntentsIntentCaptureBodyAmountDetailsLineItemsItemPaymentMethodOptions $payment_method_options;

    #[Length(max: 12)]
    public string $product_code;

    #[Required, Length(max: 1024)]
    public string $product_name;

    #[Required]
    public int $quantity;

    public PostPaymentIntentsIntentCaptureBodyAmountDetailsLineItemsItemTax $tax;

    #[Required]
    public int $unit_cost;

    #[Length(max: 12)]
    public string $unit_of_measure;
}
