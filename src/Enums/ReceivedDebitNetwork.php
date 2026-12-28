<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum ReceivedDebitNetwork: string
{
    case Ach = 'ach';
    case Card = 'card';
    case Stripe = 'stripe';
}
