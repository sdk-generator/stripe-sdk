<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\BillingPortal\Configurations\Post\Features\SubscriptionUpdate\DefaultAllowedUpdates;
use \TypedArray\TypedMap;

final class PostBillingPortalConfigurationsBodyFeaturesSubscriptionUpdateDefaultAllowedUpdates extends TypedMap
{
    protected DefaultAllowedUpdates $type;
}
