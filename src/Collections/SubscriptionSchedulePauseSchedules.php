<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\SubscriptionSchedulesResourcePauseSchedule;
use \TypedArray\TypedCollection;

final class SubscriptionSchedulePauseSchedules extends TypedCollection
{
    protected SubscriptionSchedulesResourcePauseSchedule $type;
}
