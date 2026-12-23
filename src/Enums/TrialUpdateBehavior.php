<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum TrialUpdateBehavior: string
{
    case ContinueTrial = 'continue_trial';
    case EndTrial = 'end_trial';
}
