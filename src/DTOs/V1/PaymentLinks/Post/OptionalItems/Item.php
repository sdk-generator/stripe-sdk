<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\Post\OptionalItems;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentLinks\Post\OptionalItems\Item\AdjustableQuantity;

final class Item extends DTO
{
    public AdjustableQuantity $adjustable_quantity;

    #[Required, Length(max: 5000)]
    public string $price;

    #[Required]
    public int $quantity;
}
