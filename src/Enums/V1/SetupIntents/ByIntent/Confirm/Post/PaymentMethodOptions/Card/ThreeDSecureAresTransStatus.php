<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Card;

enum ThreeDSecureAresTransStatus: string
{
    case A = 'A';
    case C = 'C';
    case I = 'I';
    case N = 'N';
    case R = 'R';
    case U = 'U';
    case Y = 'Y';
}
