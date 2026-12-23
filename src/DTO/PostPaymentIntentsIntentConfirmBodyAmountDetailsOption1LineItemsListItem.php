<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PostPaymentIntentsIntentConfirmBodyAmountDetailsOption1LineItemsListItem extends DTO
{
    public int $discount_amount;

    public PostPaymentIntentsIntentConfirmBodyAmountDetailsOption1LineItemsListItemPaymentMethodOptions $payment_method_options;

    #[Length(max: 12)]
    public string $product_code;

    #[Required, Length(max: 1024)]
    public string $product_name;

    #[Required]
    public int $quantity;

    public PostPaymentIntentsIntentConfirmBodyAmountDetailsOption1LineItemsListItemTax $tax;

    #[Required]
    public int $unit_cost;

    #[Length(max: 12)]
    public string $unit_of_measure;
}
