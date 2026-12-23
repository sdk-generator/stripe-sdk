<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Checkout\Sessions\Post\PaymentMethodOptions;

enum DemoPaySetupFutureUsage: string
{
    case None = 'none';
    case OffSession = 'off_session';
}
