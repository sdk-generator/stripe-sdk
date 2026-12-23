<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\PaymentIntents\Post\PaymentMethodOptions\Card\Option1;

enum ThreeDSecureExemptionIndicator: string
{
    case LowRisk = 'low_risk';
    case None = 'none';
}
