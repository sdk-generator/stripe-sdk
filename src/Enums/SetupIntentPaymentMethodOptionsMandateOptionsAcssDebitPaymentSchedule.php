<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum SetupIntentPaymentMethodOptionsMandateOptionsAcssDebitPaymentSchedule: string
{
    case Combined = 'combined';
    case Interval = 'interval';
    case Sporadic = 'sporadic';
}
