<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Status;

/**
 * The meter event adjustment's status.
 *
 * Used by:
 * - billing.meter_event_adjustment.Status
 * - issuing.settlement.Status
 */
enum EventAdjustmentEnum: string
{
    case Complete = 'complete';
    case Pending = 'pending';
}
