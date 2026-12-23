<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostSubscriptionSchedulesScheduleBodyPhasesItemItemsItemDiscounts, StringMap};

final class PostSubscriptionSchedulesScheduleBodyPhasesItemItemsItem extends DTO
{
    public string|PostSubscriptionSchedulesScheduleBodyPhasesItemItemsItemBillingThresholdsOption1 $billing_thresholds;

    public PostSubscriptionSchedulesScheduleBodyPhasesItemItemsItemDiscounts|string $discounts;

    public StringMap $metadata;

    #[Length(max: 5000)]
    public string $price;

    public PostSubscriptionSchedulesScheduleBodyPhasesItemItemsItemPriceData $price_data;

    public int $quantity;

    public StringMap|string $tax_rates;
}
