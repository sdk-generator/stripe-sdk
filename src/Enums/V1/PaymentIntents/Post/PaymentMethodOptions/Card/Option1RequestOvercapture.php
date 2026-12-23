<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\PaymentIntents\Post\PaymentMethodOptions\Card;

enum Option1RequestOvercapture: string
{
    case IfAvailable = 'if_available';
    case NeverModel = 'never';
}
