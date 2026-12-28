<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PaymentsPrimitivesPaymentRecordsResourcePaymentMethodCardDetailsResourceThreeDSecureAuthenticationFlow: string
{
    case Challenge = 'challenge';
    case Frictionless = 'frictionless';
}
