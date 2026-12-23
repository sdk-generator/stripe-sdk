<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Entitlements\ActiveEntitlement;
use \TypedArray\TypedCollection;

final class GetEntitlementsActiveEntitlementsResponse200Data extends TypedCollection
{
    protected ActiveEntitlement $type;
}
