<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\PauseSchedules\Item;
use \TypedArray\TypedCollection;

final class PostSubscriptionSchedulesScheduleBodyPauseSchedules extends TypedCollection
{
    protected Item $type;
}
