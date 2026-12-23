<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\Phases\Item\Discounts\Item;
use \TypedArray\TypedCollection;

final class PostSubscriptionSchedulesScheduleBodyPhasesItemDiscounts extends TypedCollection
{
    protected Item $type;
}
