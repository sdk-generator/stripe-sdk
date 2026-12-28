<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\SubscriptionScheduleConfigurationItem;
use \TypedArray\TypedCollection;

final class SubscriptionScheduleConfigurationItemArray extends TypedCollection
{
    protected SubscriptionScheduleConfigurationItem $type;
}
