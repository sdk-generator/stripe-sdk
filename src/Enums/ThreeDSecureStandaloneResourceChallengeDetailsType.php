<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum ThreeDSecureStandaloneResourceChallengeDetailsType: string
{
    case Mandated = 'mandated';
    case Preferred = 'preferred';
}
