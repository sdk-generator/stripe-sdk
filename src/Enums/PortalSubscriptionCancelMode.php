<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PortalSubscriptionCancelMode: string
{
    case AtPeriodEnd = 'at_period_end';
    case Immediately = 'immediately';
}
