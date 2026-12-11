<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Object;

/**
 * String representing the object's type. Objects of the same type share the same value.
 *
 * Used by:
 * - billing_portal.configuration.Object
 */
enum PortalConfigurationEnum: string
{
    case BillingPortalconfiguration = 'billing_portal.configuration';
}
