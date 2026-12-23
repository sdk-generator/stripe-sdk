<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum ThreeDSecureDetailsChargeAuthenticationFlow: string
{
    case Challenge = 'challenge';
    case Frictionless = 'frictionless';
}
