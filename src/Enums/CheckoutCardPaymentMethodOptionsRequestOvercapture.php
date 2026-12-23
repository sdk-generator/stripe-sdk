<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum CheckoutCardPaymentMethodOptionsRequestOvercapture: string
{
    case IfAvailable = 'if_available';
    case NeverModel = 'never';
}
