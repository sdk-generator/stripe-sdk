<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\BillingPortal\Configurations\ByConfiguration\Post\Features\SubscriptionUpdate;

use \StripeSDK\Enums\V1\BillingPortal\Configurations\ByConfiguration\Post\Features\SubscriptionUpdate\DefaultAllowedUpdates\Item;
use \TypedArray\TypedMap;

final class DefaultAllowedUpdates extends TypedMap
{
    protected Item $type;
}
