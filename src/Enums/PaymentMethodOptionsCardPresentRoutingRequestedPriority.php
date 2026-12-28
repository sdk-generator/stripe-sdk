<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PaymentMethodOptionsCardPresentRoutingRequestedPriority: string
{
    case Domestic = 'domestic';
    case International = 'international';
}
