<?php

declare(strict_types=1);

namespace StripeSDK\Enums\PauseSchedulesDTOVariant1ItemResumeDTOVariant1\ResumeAt\Duration;

enum DurationIntervalEnum: string
{
    case Day = 'day';
    case Month = 'month';
    case Week = 'week';
    case Year = 'year';
}
