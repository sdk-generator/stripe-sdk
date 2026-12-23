<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Quotes\Post\LineItems;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostQuotesBodyLineItemsItemDiscounts, StringMap};
use \StripeSDK\DTOs\V1\Quotes\Post\LineItems\Item\PriceData;

final class Item extends DTO
{
    public PostQuotesBodyLineItemsItemDiscounts|string $discounts;

    #[Length(max: 5000)]
    public string $price;

    public PriceData $price_data;

    public int $quantity;

    public StringMap|string $tax_rates;
}
