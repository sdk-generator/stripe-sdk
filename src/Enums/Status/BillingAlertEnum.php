<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Status;

/**
 * Status of the alert. This can be active, inactive or archived.
 *
 * Used by:
 * - billing.alert.Status
 */
enum BillingAlertEnum: string
{
    case Active = 'active';
    case Archived = 'archived';
    case Inactive = 'inactive';
}
