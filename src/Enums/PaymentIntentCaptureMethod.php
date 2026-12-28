<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PaymentIntentCaptureMethod: string
{
    case Automatic = 'automatic';
    case AutomaticAsync = 'automatic_async';
    case Manual = 'manual';
}
