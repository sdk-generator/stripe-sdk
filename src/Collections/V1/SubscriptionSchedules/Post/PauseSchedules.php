<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\SubscriptionSchedules\Post;

use \StripeSDK\DTOs\V1\SubscriptionSchedules\Post\PauseSchedules\Item;
use \TypedArray\TypedCollection;

final class PauseSchedules extends TypedCollection
{
    protected Item $type;
}
