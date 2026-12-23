<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\Post\LineItems;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentLinks\Post\LineItems\Item\{AdjustableQuantity, PriceData};

final class Item extends DTO
{
    public AdjustableQuantity $adjustable_quantity;

    #[Length(max: 5000)]
    public string $price;

    public PriceData $price_data;

    #[Required]
    public int $quantity;
}
