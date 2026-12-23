<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostQuotesQuoteBodyLineItemsItemDiscounts, StringMap};

final class PostQuotesQuoteBodyLineItemsItem extends DTO
{
    public PostQuotesQuoteBodyLineItemsItemDiscounts|string $discounts;

    #[Length(max: 5000)]
    public string $id;

    #[Length(max: 5000)]
    public string $price;

    public PostQuotesQuoteBodyLineItemsItemPriceData $price_data;

    public int $quantity;

    public StringMap|string $tax_rates;
}
