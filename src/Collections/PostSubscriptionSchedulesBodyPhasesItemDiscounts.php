<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\SubscriptionSchedules\Post\Phases\Item\Discounts\Item;
use \TypedArray\TypedCollection;

final class PostSubscriptionSchedulesBodyPhasesItemDiscounts extends TypedCollection
{
    protected Item $type;
}
