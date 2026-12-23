<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\BillingPortal\Configurations\ByConfiguration\Post\Features\SubscriptionUpdate\DefaultAllowedUpdates;
use \TypedArray\TypedMap;

final class PostBillingPortalConfigurationsConfigurationBodyFeaturesSubscriptionUpdateDefaultAllowedUpdates extends TypedMap
{
    protected DefaultAllowedUpdates $type;
}
