<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostSubscriptionsSubscriptionExposedIdBodyItemsItemDiscounts, StringMap};

final class PostSubscriptionsSubscriptionExposedIdBodyItemsItem extends DTO
{
    public string|PostSubscriptionsSubscriptionExposedIdBodyItemsItemBillingThresholdsOption1 $billing_thresholds;

    public bool $clear_usage;

    public PostSubscriptionsSubscriptionExposedIdBodyItemsItemCurrentTrial $current_trial;

    public bool $deleted;

    public PostSubscriptionsSubscriptionExposedIdBodyItemsItemDiscounts|string $discounts;

    #[Length(max: 5000)]
    public string $id;

    public string|stdClass $metadata;

    #[Length(max: 5000)]
    public string $price;

    public PostSubscriptionsSubscriptionExposedIdBodyItemsItemPriceData $price_data;

    public int $quantity;

    public StringMap|string $tax_rates;
}
