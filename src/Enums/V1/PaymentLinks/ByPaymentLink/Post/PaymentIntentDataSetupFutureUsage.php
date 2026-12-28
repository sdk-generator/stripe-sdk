<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\PaymentLinks\ByPaymentLink\Post;

enum PaymentIntentDataSetupFutureUsage: string
{
    case Valuee3b0c44298fc = '';
    case OffSession = 'off_session';
    case OnSession = 'on_session';
}
