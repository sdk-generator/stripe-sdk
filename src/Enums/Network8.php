<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Network8: string
{
    case Ach = 'ach';
    case Stripe = 'stripe';
}
