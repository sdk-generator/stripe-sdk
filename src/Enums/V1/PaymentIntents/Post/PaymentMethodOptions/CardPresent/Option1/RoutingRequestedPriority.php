<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\PaymentIntents\Post\PaymentMethodOptions\CardPresent\Option1;

enum RoutingRequestedPriority: string
{
    case Domestic = 'domestic';
    case International = 'international';
}
