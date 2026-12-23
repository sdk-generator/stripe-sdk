<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Twint;

enum Option1SetupFutureUsage: string
{
    case None = 'none';
    case OffSession = 'off_session';
}
