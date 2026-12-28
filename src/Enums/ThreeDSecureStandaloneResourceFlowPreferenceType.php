<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum ThreeDSecureStandaloneResourceFlowPreferenceType: string
{
    case Challenge = 'challenge';
    case DataShare = 'data_share';
    case Frictionless = 'frictionless';
}
