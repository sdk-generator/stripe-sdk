<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\BillingPortal\Configurations\Post\Features\CustomerUpdate\AllowedUpdates;
use \TypedArray\TypedMap;

final class PostBillingPortalConfigurationsBodyFeaturesCustomerUpdateAllowedUpdates extends TypedMap
{
    protected AllowedUpdates $type;
}
