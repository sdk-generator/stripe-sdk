<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Object;

/**
 * String representing the object's type. Objects of the same type share the same value.
 *
 * Used by:
 * - billing.meter_event.Object
 */
enum MeterEventEnum: string
{
    case BillingmeterEvent = 'billing.meter_event';
}
