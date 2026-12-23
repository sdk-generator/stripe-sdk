<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\BySession\Post\LineItems;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Checkout\Sessions\BySession\Post\LineItems\Item\{AdjustableQuantity, PriceData};

final class Item extends DTO
{
    public AdjustableQuantity $adjustable_quantity;

    #[Length(max: 5000)]
    public string $id;

    public string|stdClass $metadata;

    #[Length(max: 5000)]
    public string $price;

    public PriceData $price_data;

    public int $quantity;

    public StringMap|string $tax_rates;
}
