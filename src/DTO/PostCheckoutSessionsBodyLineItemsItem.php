<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostCheckoutSessionsBodyLineItemsItem extends DTO
{
    public PostCheckoutSessionsBodyLineItemsItemAdjustableQuantity $adjustable_quantity;

    public StringMap $metadata;

    #[Length(max: 5000)]
    public string $price;

    public PostCheckoutSessionsBodyLineItemsItemPriceData $price_data;

    public int $quantity;

    public StringMap $tax_rates;
}
