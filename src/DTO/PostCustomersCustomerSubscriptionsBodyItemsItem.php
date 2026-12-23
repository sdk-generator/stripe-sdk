<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostCustomersCustomerSubscriptionsBodyItemsItemDiscounts, StringMap};

final class PostCustomersCustomerSubscriptionsBodyItemsItem extends DTO
{
    public string|PostCustomersCustomerSubscriptionsBodyItemsItemBillingThresholdsOption1 $billing_thresholds;

    public PostCustomersCustomerSubscriptionsBodyItemsItemCurrentTrial $current_trial;

    public PostCustomersCustomerSubscriptionsBodyItemsItemDiscounts|string $discounts;

    public StringMap $metadata;

    #[Length(max: 5000)]
    public string $price;

    public PostCustomersCustomerSubscriptionsBodyItemsItemPriceData $price_data;

    public int $quantity;

    public StringMap|string $tax_rates;
}
