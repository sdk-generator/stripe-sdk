<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PaymentIntentPaymentMethodOptionsCardRequestThreeDSecure: string
{
    case Any = 'any';
    case Automatic = 'automatic';
    case Challenge = 'challenge';
}
