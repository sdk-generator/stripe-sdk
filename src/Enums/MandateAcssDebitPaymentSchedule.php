<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum MandateAcssDebitPaymentSchedule: string
{
    case Combined = 'combined';
    case Interval = 'interval';
    case Sporadic = 'sporadic';
}
