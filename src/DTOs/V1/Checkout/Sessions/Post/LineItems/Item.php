<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\LineItems;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Checkout\Sessions\Post\LineItems\Item\{AdjustableQuantity, PriceData};

final class Item extends DTO
{
    public AdjustableQuantity $adjustable_quantity;

    public StringMap $metadata;

    #[Length(max: 5000)]
    public string $price;

    public PriceData $price_data;

    public int $quantity;

    public StringMap $tax_rates;
}
