<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Defines the type of the alert.
 *
 * Used by:
 * - billing.alert.Alert_type
 * - V1.Billing.Alerts.Get.Query.Alert_type
 * - V1.Billing.Alerts.Post.Alert_type
 */
enum AlertTypeEnum: string
{
    case UsageThreshold = 'usage_threshold';
}
