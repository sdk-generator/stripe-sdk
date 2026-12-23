<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum InitiatedBy: string
{
    case Stripe = 'stripe';
    case User = 'user';
}
