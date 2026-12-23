<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\BillingPortal\Configurations\ByConfiguration\Post\Features\CustomerUpdate\AllowedUpdates;
use \TypedArray\TypedMap;

final class PostBillingPortalConfigurationsConfigurationBodyFeaturesCustomerUpdateAllowedUpdates extends TypedMap
{
    protected AllowedUpdates $type;
}
