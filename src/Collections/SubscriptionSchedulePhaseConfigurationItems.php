<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\SubscriptionScheduleConfigurationItem;
use \TypedArray\TypedCollection;

final class SubscriptionSchedulePhaseConfigurationItems extends TypedCollection
{
    protected SubscriptionScheduleConfigurationItem $type;
}
