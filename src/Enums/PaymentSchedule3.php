<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PaymentSchedule3: string
{
    case Halfyearly = 'halfyearly';
    case Monthly = 'monthly';
    case Quarterly = 'quarterly';
    case Weekly = 'weekly';
    case Yearly = 'yearly';
}
