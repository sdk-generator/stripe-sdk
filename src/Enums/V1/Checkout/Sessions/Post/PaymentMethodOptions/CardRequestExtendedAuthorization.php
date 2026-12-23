<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Checkout\Sessions\Post\PaymentMethodOptions;

enum CardRequestExtendedAuthorization: string
{
    case IfAvailable = 'if_available';
    case NeverModel = 'never';
}
