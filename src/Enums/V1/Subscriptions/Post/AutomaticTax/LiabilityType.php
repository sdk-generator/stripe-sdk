<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Subscriptions\Post\AutomaticTax;

enum LiabilityType: string
{
    case Account = 'account';
    case SelfModel = 'self';
}
