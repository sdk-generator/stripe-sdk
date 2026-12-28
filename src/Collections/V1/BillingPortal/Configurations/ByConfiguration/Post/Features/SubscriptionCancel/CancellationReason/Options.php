<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\BillingPortal\Configurations\ByConfiguration\Post\Features\SubscriptionCancel\CancellationReason;

use \StripeSDK\Enums\V1\BillingPortal\Configurations\ByConfiguration\Post\Features\SubscriptionCancel\CancellationReason\Options\Item;
use \TypedArray\TypedMap;

final class Options extends TypedMap
{
    protected Item $type;
}
