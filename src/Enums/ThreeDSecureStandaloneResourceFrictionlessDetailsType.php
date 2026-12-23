<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum ThreeDSecureStandaloneResourceFrictionlessDetailsType: string
{
    case LowRisk = 'low_risk';
    case None = 'none';
}
