<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum BillingCycleAnchor2: string
{
    case Automatic = 'automatic';
    case PhaseStart = 'phase_start';
}
