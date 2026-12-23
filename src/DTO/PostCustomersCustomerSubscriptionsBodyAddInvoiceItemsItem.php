<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostCustomersCustomerSubscriptionsBodyAddInvoiceItemsItemDiscounts, StringMap};

final class PostCustomersCustomerSubscriptionsBodyAddInvoiceItemsItem extends DTO
{
    public bool $discountable;

    public PostCustomersCustomerSubscriptionsBodyAddInvoiceItemsItemDiscounts $discounts;

    public StringMap $metadata;

    public PostCustomersCustomerSubscriptionsBodyAddInvoiceItemsItemPeriod $period;

    #[Length(max: 5000)]
    public string $price;

    public PostCustomersCustomerSubscriptionsBodyAddInvoiceItemsItemPriceData $price_data;

    public int $quantity;

    public StringMap|string $tax_rates;
}
