<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\BillingPortal\Configuration;
use \TypedArray\TypedCollection;

final class GetBillingPortalConfigurationsResponse200Data extends TypedCollection
{
    protected Configuration $type;
}
