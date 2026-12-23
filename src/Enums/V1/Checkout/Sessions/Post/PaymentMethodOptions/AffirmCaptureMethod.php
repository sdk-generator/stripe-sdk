<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Checkout\Sessions\Post\PaymentMethodOptions;

enum AffirmCaptureMethod: string
{
    case Manual = 'manual';
}
