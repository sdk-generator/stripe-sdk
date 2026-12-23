<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Mode2: string
{
    case Payment = 'payment';
    case Setup = 'setup';
    case Subscription = 'subscription';
}
