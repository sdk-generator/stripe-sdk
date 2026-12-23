<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostSubscriptionSchedulesBodyPhasesItemItemsItemDiscounts, StringMap};

final class PostSubscriptionSchedulesBodyPhasesItemItemsItem extends DTO
{
    public string|PostSubscriptionSchedulesBodyPhasesItemItemsItemBillingThresholdsOption1 $billing_thresholds;

    public PostSubscriptionSchedulesBodyPhasesItemItemsItemDiscounts|string $discounts;

    public StringMap $metadata;

    #[Length(max: 5000)]
    public string $price;

    public PostSubscriptionSchedulesBodyPhasesItemItemsItemPriceData $price_data;

    public int $quantity;

    public StringMap|string $tax_rates;
}
