<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PaymentIntentTypeSpecificPaymentMethodOptionsClientVerificationMethod: string
{
    case Automatic = 'automatic';
    case Instant = 'instant';
    case Microdeposits = 'microdeposits';
}
