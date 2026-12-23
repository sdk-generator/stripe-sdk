<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PaymentIntentPaymentMethodOptionsCardRequestOvercapture: string
{
    case IfAvailable = 'if_available';
    case NeverModel = 'never';
}
