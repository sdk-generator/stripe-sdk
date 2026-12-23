<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\SubscriptionSchedulePhaseConfiguration;
use \TypedArray\TypedCollection;

final class SubscriptionSchedulePhases extends TypedCollection
{
    protected SubscriptionSchedulePhaseConfiguration $type;
}
