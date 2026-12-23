<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\BillingPortal\Configurations\Post\Features\SubscriptionUpdate\Products\Item;
use \TypedArray\TypedCollection;

final class PostBillingPortalConfigurationsBodyFeaturesSubscriptionUpdateProducts extends TypedCollection
{
    protected Item $type;
}
