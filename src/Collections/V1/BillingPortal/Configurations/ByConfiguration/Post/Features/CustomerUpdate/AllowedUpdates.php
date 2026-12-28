<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\BillingPortal\Configurations\ByConfiguration\Post\Features\CustomerUpdate;

use \StripeSDK\Enums\V1\BillingPortal\Configurations\ByConfiguration\Post\Features\CustomerUpdate\AllowedUpdates\Item;
use \TypedArray\TypedMap;

final class AllowedUpdates extends TypedMap
{
    protected Item $type;
}
