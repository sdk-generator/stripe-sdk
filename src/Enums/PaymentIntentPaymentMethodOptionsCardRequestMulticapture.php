<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PaymentIntentPaymentMethodOptionsCardRequestMulticapture: string
{
    case IfAvailable = 'if_available';
    case NeverModel = 'never';
}
