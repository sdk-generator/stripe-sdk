<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum AutomaticTaxDisabledReason: string
{
    case FinalizationRequiresLocationInputs = 'finalization_requires_location_inputs';
    case FinalizationSystemError = 'finalization_system_error';
}
