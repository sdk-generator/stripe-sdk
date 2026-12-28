<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\SubscriptionSchedules\Post;

use \StripeSDK\DTOs\V1\SubscriptionSchedules\Post\Phases\Item;
use \TypedArray\TypedCollection;

final class Phases extends TypedCollection
{
    protected Item $type;
}
