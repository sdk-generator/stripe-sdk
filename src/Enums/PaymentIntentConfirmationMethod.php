<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PaymentIntentConfirmationMethod: string
{
    case Automatic = 'automatic';
    case Manual = 'manual';
}
