<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Quotes\ByQuote\Post\LineItems;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostQuotesQuoteBodyLineItemsItemDiscounts, StringMap};
use \StripeSDK\DTOs\V1\Quotes\ByQuote\Post\LineItems\Item\PriceData;

final class Item extends DTO
{
    public PostQuotesQuoteBodyLineItemsItemDiscounts|string $discounts;

    #[Length(max: 5000)]
    public string $id;

    #[Length(max: 5000)]
    public string $price;

    public PriceData $price_data;

    public int $quantity;

    public StringMap|string $tax_rates;
}
