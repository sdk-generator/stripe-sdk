<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Checkout\Sessions\Post\PaymentMethodOptions;

enum PaypalSetupFutureUsage: string
{
    case Valuee3b0c44298fc = '';
    case None = 'none';
    case OffSession = 'off_session';
}
