<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Mode4: string
{
    case AtPeriodEnd = 'at_period_end';
    case Immediately = 'immediately';
}
