<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Subscriptions\BySubscriptionExposedId\Post\BillingSchedules\Item\AppliesTo\Item;
use \TypedArray\TypedCollection;

final class PostSubscriptionsSubscriptionExposedIdBodyBillingSchedulesItemAppliesTo extends TypedCollection
{
    protected Item $type;
}
