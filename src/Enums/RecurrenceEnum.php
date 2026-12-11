<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Defines how the alert will behave.
 *
 * Used by:
 * - thresholds_resource_usage_threshold_config.Recurrence
 * - V1.Billing.Alerts.Post.Usage_threshold.Recurrence
 */
enum RecurrenceEnum: string
{
    case OneTime = 'one_time';
}
