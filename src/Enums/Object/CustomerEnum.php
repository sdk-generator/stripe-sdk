<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Object;

/**
 * String representing the object's type. Objects of the same type share the same value.
 *
 * Used by:
 * - customer.Object
 * - deleted_customer.Object
 * - thresholds_resource_usage_alert_filter.Type
 * - V1.Billing.Alerts.Post.Usage_threshold.FiltersItem.Type
 */
enum CustomerEnum: string
{
    case Customer = 'customer';
}
