<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\SubscriptionSchedule;
use \TypedArray\TypedCollection;

final class SubscriptionScheduleArray extends TypedCollection
{
    protected SubscriptionSchedule $type;
}
