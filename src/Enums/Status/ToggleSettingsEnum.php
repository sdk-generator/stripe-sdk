<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Status;

/**
 * Whether the Feature is operational.
 *
 * Used by:
 * - treasury_financial_accounts_resource_aba_toggle_settings.Status
 * - treasury_financial_accounts_resource_inbound_ach_toggle_settings.Status
 * - treasury_financial_accounts_resource_outbound_ach_toggle_settings.Status
 * - treasury_financial_accounts_resource_toggle_settings.Status
 */
enum ToggleSettingsEnum: string
{
    case Active = 'active';
    case Pending = 'pending';
    case Restricted = 'restricted';
}
