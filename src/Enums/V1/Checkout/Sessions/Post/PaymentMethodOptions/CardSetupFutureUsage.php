<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Checkout\Sessions\Post\PaymentMethodOptions;

enum CardSetupFutureUsage: string
{
    case OffSession = 'off_session';
    case OnSession = 'on_session';
}
