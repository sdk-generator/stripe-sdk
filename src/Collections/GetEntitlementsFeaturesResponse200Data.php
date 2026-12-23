<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\EntitlementsFeature;
use \TypedArray\TypedCollection;

final class GetEntitlementsFeaturesResponse200Data extends TypedCollection
{
    protected EntitlementsFeature $type;
}
