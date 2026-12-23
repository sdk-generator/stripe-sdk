<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum SubscriptionAutomaticTaxDisabledReason: string
{
    case RequiresLocationInputs = 'requires_location_inputs';
}
