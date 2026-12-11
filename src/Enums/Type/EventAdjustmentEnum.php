<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * Specifies whether to cancel a single event or a range of events for a time period. Time period cancellation is not supported yet.
 *
 * Used by:
 * - billing.meter_event_adjustment.Type
 * - V1.Billing.MeterEventAdjustments.Post.Type
 */
enum EventAdjustmentEnum: string
{
    case Cancel = 'cancel';
}
