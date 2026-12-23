<?php
declare(strict_types=1);

namespace StripeSDK\Enums\Checkout;

enum SessionMode: string
{
    case Payment = 'payment';
    case Setup = 'setup';
    case Subscription = 'subscription';
}
