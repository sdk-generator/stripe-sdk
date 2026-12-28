<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum SubscriptionSchedulePhaseConfigurationBillingCycleAnchor: string
{
    case Automatic = 'automatic';
    case PhaseStart = 'phase_start';
}
