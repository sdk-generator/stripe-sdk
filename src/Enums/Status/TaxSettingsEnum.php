<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Status;

/**
 * Whether these settings have the information Stripe Tax needs to calculate tax. It doesn't reflect whether your integration is ready to collect tax.
 *
 * Used by:
 * - tax.settings.Status
 */
enum TaxSettingsEnum: string
{
    case Active = 'active';
    case Pending = 'pending';
}
