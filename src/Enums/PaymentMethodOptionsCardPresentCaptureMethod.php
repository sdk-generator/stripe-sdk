<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PaymentMethodOptionsCardPresentCaptureMethod: string
{
    case Manual = 'manual';
    case ManualPreferred = 'manual_preferred';
}
