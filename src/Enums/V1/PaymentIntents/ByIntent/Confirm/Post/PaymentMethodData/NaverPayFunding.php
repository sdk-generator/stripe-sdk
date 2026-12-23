<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodData;

enum NaverPayFunding: string
{
    case Card = 'card';
    case Points = 'points';
}
