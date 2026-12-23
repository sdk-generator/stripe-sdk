<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Subscriptions\Post\BillingSchedules\Item;
use \TypedArray\TypedCollection;

final class PostSubscriptionsBodyBillingSchedules extends TypedCollection
{
    protected Item $type;
}
