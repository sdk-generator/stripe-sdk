<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Card;

enum Option1RequestExtendedAuthorization: string
{
    case IfAvailable = 'if_available';
    case NeverModel = 'never';
}
