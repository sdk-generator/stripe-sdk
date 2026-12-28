<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum CheckoutAcssDebitPaymentMethodOptionsSetupFutureUsage: string
{
    case None = 'none';
    case OffSession = 'off_session';
    case OnSession = 'on_session';
}
