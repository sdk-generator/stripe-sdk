<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\IncrementAuthorization\Post\AmountDetails\LineItems;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\IncrementAuthorization\Post\AmountDetails\LineItems\Item\{
    PaymentMethodOptions, Tax
};

final class Item extends DTO
{
    public int $discount_amount;

    public PaymentMethodOptions $payment_method_options;

    #[Length(max: 12)]
    public string $product_code;

    #[Required, Length(max: 1024)]
    public string $product_name;

    #[Required]
    public int $quantity;

    public Tax $tax;

    #[Required]
    public int $unit_cost;

    #[Length(max: 12)]
    public string $unit_of_measure;
}
