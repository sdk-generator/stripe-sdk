<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\BillingPortalConfiguration;
use \TypedArray\TypedCollection;

final class GetBillingPortalConfigurationsResponse200Data extends TypedCollection
{
    protected BillingPortalConfiguration $type;
}
