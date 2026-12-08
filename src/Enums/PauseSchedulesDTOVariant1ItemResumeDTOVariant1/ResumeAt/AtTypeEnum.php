<?php

declare(strict_types=1);

namespace StripeSDK\Enums\PauseSchedulesDTOVariant1ItemResumeDTOVariant1\ResumeAt;

enum AtTypeEnum: string
{
    case Duration = 'duration';
    case Now = 'now';
    case Timestamp = 'timestamp';
}
