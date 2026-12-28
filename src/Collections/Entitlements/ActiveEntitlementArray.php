<?php
declare(strict_types=1);

namespace StripeSDK\Collections\Entitlements;

use \StripeSDK\DTOs\Entitlements\ActiveEntitlement;
use \TypedArray\TypedCollection;

final class ActiveEntitlementArray extends TypedCollection
{
    protected ActiveEntitlement $type;
}
