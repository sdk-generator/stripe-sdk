<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostSubscriptionsSubscriptionExposedIdBodyBillingSchedulesItemAppliesTo;

final class PostSubscriptionsSubscriptionExposedIdBodyBillingSchedulesItem extends DTO
{
    public PostSubscriptionsSubscriptionExposedIdBodyBillingSchedulesItemAppliesTo $applies_to;

    public PostSubscriptionsSubscriptionExposedIdBodyBillingSchedulesItemBillUntil $bill_until;

    #[Length(max: 200)]
    public string $key;
}
