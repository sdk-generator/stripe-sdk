<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostSubscriptionsBodyItemsItemDiscounts, StringMap};

final class PostSubscriptionsBodyItemsItem extends DTO
{
    public string|PostSubscriptionsBodyItemsItemBillingThresholdsOption1 $billing_thresholds;

    public PostSubscriptionsBodyItemsItemCurrentTrial $current_trial;

    public PostSubscriptionsBodyItemsItemDiscounts|string $discounts;

    public StringMap $metadata;

    #[Length(max: 5000)]
    public string $price;

    public PostSubscriptionsBodyItemsItemPriceData $price_data;

    public int $quantity;

    public StringMap|string $tax_rates;
}
