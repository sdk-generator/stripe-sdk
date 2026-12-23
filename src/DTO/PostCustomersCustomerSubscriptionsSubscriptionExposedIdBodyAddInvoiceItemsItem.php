<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyAddInvoiceItemsItemDiscounts, StringMap
};

final class PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyAddInvoiceItemsItem extends DTO
{
    public bool $discountable;

    public PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyAddInvoiceItemsItemDiscounts $discounts;

    public StringMap $metadata;

    public PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyAddInvoiceItemsItemPeriod $period;

    #[Length(max: 5000)]
    public string $price;

    public PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyAddInvoiceItemsItemPriceData $price_data;

    public int $quantity;

    public StringMap|string $tax_rates;
}
