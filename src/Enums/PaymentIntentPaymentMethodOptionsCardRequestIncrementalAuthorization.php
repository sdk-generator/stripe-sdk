<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PaymentIntentPaymentMethodOptionsCardRequestIncrementalAuthorization: string
{
    case IfAvailable = 'if_available';
    case NeverModel = 'never';
}
