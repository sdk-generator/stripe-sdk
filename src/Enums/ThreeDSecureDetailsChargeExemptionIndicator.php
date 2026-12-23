<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum ThreeDSecureDetailsChargeExemptionIndicator: string
{
    case LowRisk = 'low_risk';
    case None = 'none';
}
