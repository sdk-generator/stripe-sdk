<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Charges\ByCharge\Refunds;

enum PostOrigin: string
{
    case CustomerBalance = 'customer_balance';
}
