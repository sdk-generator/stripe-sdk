<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Checkout\Sessions;

enum PostMode: string
{
    case Payment = 'payment';
    case Setup = 'setup';
    case Subscription = 'subscription';
}
