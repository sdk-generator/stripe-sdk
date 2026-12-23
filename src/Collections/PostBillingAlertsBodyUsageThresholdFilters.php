<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Billing\Alerts\Post\UsageThreshold\Filters\Item;
use \TypedArray\TypedCollection;

final class PostBillingAlertsBodyUsageThresholdFilters extends TypedCollection
{
    protected Item $type;
}
