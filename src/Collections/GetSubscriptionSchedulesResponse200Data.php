<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\SubscriptionSchedule;
use \TypedArray\TypedCollection;

final class GetSubscriptionSchedulesResponse200Data extends TypedCollection
{
    protected SubscriptionSchedule $type;
}
