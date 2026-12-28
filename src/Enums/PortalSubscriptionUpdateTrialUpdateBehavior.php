<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PortalSubscriptionUpdateTrialUpdateBehavior: string
{
    case ContinueTrial = 'continue_trial';
    case EndTrial = 'end_trial';
}
