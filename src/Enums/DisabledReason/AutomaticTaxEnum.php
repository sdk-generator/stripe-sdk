<?php

declare(strict_types=1);

namespace StripeSDK\Enums\DisabledReason;

/**
 * If Stripe disabled automatic tax, this enum describes why.
 *
 * Used by:
 * - automatic_tax.Disabled_reason
 */
enum AutomaticTaxEnum: string
{
    case FinalizationRequiresLocationInputs = 'finalization_requires_location_inputs';
    case FinalizationSystemError = 'finalization_system_error';
}
