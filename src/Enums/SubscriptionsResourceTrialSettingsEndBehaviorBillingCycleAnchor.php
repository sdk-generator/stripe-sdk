<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum SubscriptionsResourceTrialSettingsEndBehaviorBillingCycleAnchor: string
{
    case Now = 'now';
    case Unchanged = 'unchanged';
}
