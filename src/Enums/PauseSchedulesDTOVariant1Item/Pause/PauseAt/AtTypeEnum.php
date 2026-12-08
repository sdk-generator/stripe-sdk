<?php

declare(strict_types=1);

namespace StripeSDK\Enums\PauseSchedulesDTOVariant1Item\Pause\PauseAt;

enum AtTypeEnum: string
{
    case Now = 'now';
    case Timestamp = 'timestamp';
}
