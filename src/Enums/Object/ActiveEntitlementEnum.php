<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Object;

/**
 * String representing the object's type. Objects of the same type share the same value.
 *
 * Used by:
 * - entitlements.active_entitlement.Object
 */
enum ActiveEntitlementEnum: string
{
    case EntitlementsactiveEntitlement = 'entitlements.active_entitlement';
}
