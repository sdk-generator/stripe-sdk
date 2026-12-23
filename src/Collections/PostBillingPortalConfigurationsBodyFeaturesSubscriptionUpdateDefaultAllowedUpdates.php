<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\PortalSubscriptionUpdateDefaultAllowedUpdatesItem;
use \TypedArray\TypedMap;

final class PostBillingPortalConfigurationsBodyFeaturesSubscriptionUpdateDefaultAllowedUpdates extends TypedMap
{
    protected PortalSubscriptionUpdateDefaultAllowedUpdatesItem $type;
}
