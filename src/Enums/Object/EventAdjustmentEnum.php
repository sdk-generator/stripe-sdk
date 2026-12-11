<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Object;

/**
 * String representing the object's type. Objects of the same type share the same value.
 *
 * Used by:
 * - billing.meter_event_adjustment.Object
 */
enum EventAdjustmentEnum: string
{
    case BillingmeterEventAdjustment = 'billing.meter_event_adjustment';
}
