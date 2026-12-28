<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Billing\Alerts\Post\UsageThreshold;

use \StripeSDK\DTOs\V1\Billing\Alerts\Post\UsageThreshold\Filters\Item;
use \TypedArray\TypedCollection;

final class Filters extends TypedCollection
{
    protected Item $type;
}
