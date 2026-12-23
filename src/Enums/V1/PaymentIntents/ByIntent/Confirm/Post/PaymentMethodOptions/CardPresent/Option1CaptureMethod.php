<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\CardPresent;

enum Option1CaptureMethod: string
{
    case Manual = 'manual';
    case ManualPreferred = 'manual_preferred';
}
