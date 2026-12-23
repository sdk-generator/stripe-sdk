<?php
declare(strict_types=1);

namespace StripeSDK\Enums\Treasury;

enum CreditReversalNetwork: string
{
    case Ach = 'ach';
    case Stripe = 'stripe';
}
