<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Billing\CreditGrants;

enum PostCategory: string
{
    case Paid = 'paid';
    case Promotional = 'promotional';
}
