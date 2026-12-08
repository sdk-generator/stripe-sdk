<?php

declare(strict_types=1);

namespace StripeSDK\Enums\BillingSchedulesDTOVariant1Item\BillUntil;

enum UntilTypeEnum: string
{
    case Duration = 'duration';
    case Timestamp = 'timestamp';
}
