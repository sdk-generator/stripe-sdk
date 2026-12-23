<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum CheckoutUsBankAccountPaymentMethodOptionsVerificationMethod: string
{
    case Automatic = 'automatic';
    case Instant = 'instant';
}
