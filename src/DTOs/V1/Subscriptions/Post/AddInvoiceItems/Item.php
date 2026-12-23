<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Subscriptions\Post\AddInvoiceItems;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostSubscriptionsBodyAddInvoiceItemsItemDiscounts, StringMap};
use \StripeSDK\DTOs\V1\Subscriptions\Post\AddInvoiceItems\Item\{Period, PriceData};

final class Item extends DTO
{
    public bool $discountable;

    public PostSubscriptionsBodyAddInvoiceItemsItemDiscounts $discounts;

    public StringMap $metadata;

    public Period $period;

    #[Length(max: 5000)]
    public string $price;

    public PriceData $price_data;

    public int $quantity;

    public StringMap|string $tax_rates;
}
