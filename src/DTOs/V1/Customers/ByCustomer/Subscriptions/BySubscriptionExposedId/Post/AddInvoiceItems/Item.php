<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\AddInvoiceItems;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyAddInvoiceItemsItemDiscounts, StringMap
};
use \StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\AddInvoiceItems\Item\{
    Period, PriceData
};

final class Item extends DTO
{
    public bool $discountable;

    public PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyAddInvoiceItemsItemDiscounts $discounts;

    public StringMap $metadata;

    public Period $period;

    #[Length(max: 5000)]
    public string $price;

    public PriceData $price_data;

    public int $quantity;

    public StringMap|string $tax_rates;
}
