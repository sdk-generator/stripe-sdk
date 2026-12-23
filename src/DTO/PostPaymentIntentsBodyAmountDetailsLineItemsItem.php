<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PostPaymentIntentsBodyAmountDetailsLineItemsItem extends DTO
{
    public int $discount_amount;

    public PostPaymentIntentsBodyAmountDetailsLineItemsItemPaymentMethodOptions $payment_method_options;

    #[Length(max: 12)]
    public string $product_code;

    #[Required, Length(max: 1024)]
    public string $product_name;

    #[Required]
    public int $quantity;

    public PostPaymentIntentsBodyAmountDetailsLineItemsItemTax $tax;

    #[Required]
    public int $unit_cost;

    #[Length(max: 12)]
    public string $unit_of_measure;
}
