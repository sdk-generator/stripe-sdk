<?php

declare(strict_types=1);

namespace StripeSDK\Enums\DisabledReason;

/**
 * If Stripe disabled automatic tax, this enum describes why.
 *
 * Used by:
 * - schedules_phase_automatic_tax.Disabled_reason
 * - subscription_automatic_tax.Disabled_reason
 * - subscription_schedules_resource_default_settings_automatic_tax.Disabled_reason
 */
enum PhaseAutomaticTaxEnum: string
{
    case RequiresLocationInputs = 'requires_location_inputs';
}
