<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\PortalCustomerUpdateAllowedUpdatesItem;
use \TypedArray\TypedMap;

final class PostBillingPortalConfigurationsConfigurationBodyFeaturesCustomerUpdateAllowedUpdates extends TypedMap
{
    protected PortalCustomerUpdateAllowedUpdatesItem $type;
}
