<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodData;

enum NaverPayFunding: string
{
    case Card = 'card';
    case Points = 'points';
}
