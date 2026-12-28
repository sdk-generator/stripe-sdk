<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\AcssDebit;

enum Option1SetupFutureUsage: string
{
    case Valuee3b0c44298fc = '';
    case None = 'none';
    case OffSession = 'off_session';
    case OnSession = 'on_session';
}
