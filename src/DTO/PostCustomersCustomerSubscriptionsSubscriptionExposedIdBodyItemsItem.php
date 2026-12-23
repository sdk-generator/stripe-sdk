<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyItemsItemDiscounts, StringMap};

final class PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyItemsItem extends DTO
{
    public string|PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyItemsItemBillingThresholdsOption1 $billing_thresholds;

    public bool $clear_usage;

    public PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyItemsItemCurrentTrial $current_trial;

    public bool $deleted;

    public PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyItemsItemDiscounts|string $discounts;

    #[Length(max: 5000)]
    public string $id;

    public string|stdClass $metadata;

    #[Length(max: 5000)]
    public string $price;

    public PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyItemsItemPriceData $price_data;

    public int $quantity;

    public StringMap|string $tax_rates;
}
