<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\PaymentMethods\Post;

enum NaverPayFunding: string
{
    case Card = 'card';
    case Points = 'points';
}
