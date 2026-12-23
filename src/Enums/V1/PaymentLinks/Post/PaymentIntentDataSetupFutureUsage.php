<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\PaymentLinks\Post;

enum PaymentIntentDataSetupFutureUsage: string
{
    case OffSession = 'off_session';
    case OnSession = 'on_session';
}
