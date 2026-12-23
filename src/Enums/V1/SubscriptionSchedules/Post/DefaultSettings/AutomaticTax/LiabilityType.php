<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\SubscriptionSchedules\Post\DefaultSettings\AutomaticTax;

enum LiabilityType: string
{
    case Account = 'account';
    case SelfModel = 'self';
}
