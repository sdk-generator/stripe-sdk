<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\SubscriptionSchedules\BySchedule\Post;

use \StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\PauseSchedules\Item;
use \TypedArray\TypedCollection;

final class PauseSchedules extends TypedCollection
{
    protected Item $type;
}
