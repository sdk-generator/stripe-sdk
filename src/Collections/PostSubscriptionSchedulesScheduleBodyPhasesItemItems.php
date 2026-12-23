<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\Phases\Item\Items\Item;
use \TypedArray\TypedCollection;

final class PostSubscriptionSchedulesScheduleBodyPhasesItemItems extends TypedCollection
{
    protected Item $type;
}
