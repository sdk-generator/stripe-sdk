<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostSubscriptionsSubscriptionExposedIdBodyAddInvoiceItemsItemDiscounts, StringMap};

final class PostSubscriptionsSubscriptionExposedIdBodyAddInvoiceItemsItem extends DTO
{
    public bool $discountable;

    public PostSubscriptionsSubscriptionExposedIdBodyAddInvoiceItemsItemDiscounts $discounts;

    public StringMap $metadata;

    public PostSubscriptionsSubscriptionExposedIdBodyAddInvoiceItemsItemPeriod $period;

    #[Length(max: 5000)]
    public string $price;

    public PostSubscriptionsSubscriptionExposedIdBodyAddInvoiceItemsItemPriceData $price_data;

    public int $quantity;

    public StringMap|string $tax_rates;
}
