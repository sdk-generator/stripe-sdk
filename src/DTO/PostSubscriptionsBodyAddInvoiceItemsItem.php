<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostSubscriptionsBodyAddInvoiceItemsItemDiscounts, StringMap};

final class PostSubscriptionsBodyAddInvoiceItemsItem extends DTO
{
    public bool $discountable;

    public PostSubscriptionsBodyAddInvoiceItemsItemDiscounts $discounts;

    public StringMap $metadata;

    public PostSubscriptionsBodyAddInvoiceItemsItemPeriod $period;

    #[Length(max: 5000)]
    public string $price;

    public PostSubscriptionsBodyAddInvoiceItemsItemPriceData $price_data;

    public int $quantity;

    public StringMap|string $tax_rates;
}
