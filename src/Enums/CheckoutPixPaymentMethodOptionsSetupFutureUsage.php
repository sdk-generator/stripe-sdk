<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum CheckoutPixPaymentMethodOptionsSetupFutureUsage: string
{
    case None = 'none';
    case OffSession = 'off_session';
}
