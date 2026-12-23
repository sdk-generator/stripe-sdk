<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostQuotesBodyLineItemsItemDiscounts, StringMap};

final class PostQuotesBodyLineItemsItem extends DTO
{
    public PostQuotesBodyLineItemsItemDiscounts|string $discounts;

    #[Length(max: 5000)]
    public string $price;

    public PostQuotesBodyLineItemsItemPriceData $price_data;

    public int $quantity;

    public StringMap|string $tax_rates;
}
