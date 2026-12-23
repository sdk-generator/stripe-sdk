<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum SchedulesPhaseAutomaticTaxDisabledReason: string
{
    case RequiresLocationInputs = 'requires_location_inputs';
}
