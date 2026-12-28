<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Subscriptions\BySubscriptionExposedId\Post\BillingSchedules\Item;

use \StripeSDK\DTOs\V1\Subscriptions\BySubscriptionExposedId\Post\BillingSchedules\Item\AppliesTo\Item;
use \TypedArray\TypedCollection;

final class AppliesTo extends TypedCollection
{
    protected Item $type;
}
