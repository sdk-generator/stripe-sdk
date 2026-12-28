<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\SubscriptionSchedulePhaseConfiguration;
use \TypedArray\TypedCollection;

final class SubscriptionSchedulePhaseConfigurationArray extends TypedCollection
{
    protected SubscriptionSchedulePhaseConfiguration $type;
}
