<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\PaymentLinks\Post\AutomaticTax;

enum LiabilityType: string
{
    case Account = 'account';
    case SelfModel = 'self';
}
