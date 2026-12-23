<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum SetupIntentPaymentMethodOptionsCardMandateOptionsInterval: string
{
    case Day = 'day';
    case Month = 'month';
    case Sporadic = 'sporadic';
    case Week = 'week';
    case Year = 'year';
}
