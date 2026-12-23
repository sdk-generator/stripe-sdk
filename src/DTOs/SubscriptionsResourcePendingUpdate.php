<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    StringMap, SubscriptionsResourcePendingUpdateDiscounts, SubscriptionsResourcePendingUpdateSubscriptionItems
};

final class SubscriptionsResourcePendingUpdate extends DTO
{
    public ?int $billing_cycle_anchor;

    public ?bool $cancel_at_period_end;

    public ?Discount $discount;

    public ?SubscriptionsResourcePendingUpdateDiscounts $discounts;

    #[Required]
    public int $expires_at;

    public ?StringMap $metadata;

    public ?SubscriptionsResourcePendingUpdateSubscriptionItems $subscription_items;

    public ?int $trial_end;

    public ?bool $trial_from_plan;
}
