<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostCheckoutSessionsSessionBodyLineItemsItem extends DTO
{
    public PostCheckoutSessionsSessionBodyLineItemsItemAdjustableQuantity $adjustable_quantity;

    #[Length(max: 5000)]
    public string $id;

    public string|stdClass $metadata;

    #[Length(max: 5000)]
    public string $price;

    public PostCheckoutSessionsSessionBodyLineItemsItemPriceData $price_data;

    public int $quantity;

    public StringMap|string $tax_rates;
}
