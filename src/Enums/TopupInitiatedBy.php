<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum TopupInitiatedBy: string
{
    case Stripe = 'stripe';
    case User = 'user';
}
