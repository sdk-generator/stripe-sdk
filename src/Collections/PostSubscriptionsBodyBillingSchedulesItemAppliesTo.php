<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Subscriptions\Post\BillingSchedules\Item\AppliesTo\Item;
use \TypedArray\TypedCollection;

final class PostSubscriptionsBodyBillingSchedulesItemAppliesTo extends TypedCollection
{
    protected Item $type;
}
