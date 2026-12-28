<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\BillingPortal\Configurations\ByConfiguration\Post\Features\SubscriptionUpdate\ScheduleAtPeriodEnd;

use \StripeSDK\DTOs\V1\BillingPortal\Configurations\ByConfiguration\Post\Features\SubscriptionUpdate\ScheduleAtPeriodEnd\Conditions\Item;
use \TypedArray\TypedCollection;

final class Conditions extends TypedCollection
{
    protected Item $type;
}
