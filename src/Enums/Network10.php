<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Network10: string
{
    case Ach = 'ach';
    case Card = 'card';
    case Stripe = 'stripe';
}
