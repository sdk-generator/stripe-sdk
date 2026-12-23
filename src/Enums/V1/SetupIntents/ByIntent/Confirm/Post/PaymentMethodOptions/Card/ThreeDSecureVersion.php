<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Card;

enum ThreeDSecureVersion: string
{
    case N102 = '1.0.2';
    case N210 = '2.1.0';
    case N220 = '2.2.0';
    case N230 = '2.3.0';
    case N231 = '2.3.1';
}
