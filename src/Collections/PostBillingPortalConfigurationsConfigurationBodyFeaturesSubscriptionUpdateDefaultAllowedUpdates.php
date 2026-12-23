<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\PortalSubscriptionUpdateDefaultAllowedUpdatesItem;
use \TypedArray\TypedMap;

final class PostBillingPortalConfigurationsConfigurationBodyFeaturesSubscriptionUpdateDefaultAllowedUpdates extends TypedMap
{
    protected PortalSubscriptionUpdateDefaultAllowedUpdatesItem $type;
}
