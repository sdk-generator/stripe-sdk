<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\SubscriptionsResourceBillingSchedules;
use \TypedArray\TypedCollection;

final class SubscriptionBillingSchedules extends TypedCollection
{
    protected SubscriptionsResourceBillingSchedules $type;
}
