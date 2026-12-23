<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Card\Option1;

enum ThreeDSecureElectronicCommerceIndicator: string
{
    case N01 = '01';
    case N02 = '02';
    case N05 = '05';
    case N06 = '06';
    case N07 = '07';
}
