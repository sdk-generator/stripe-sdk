<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Entitlements\Feature;
use \TypedArray\TypedCollection;

final class GetEntitlementsFeaturesResponse200Data extends TypedCollection
{
    protected Feature $type;
}
