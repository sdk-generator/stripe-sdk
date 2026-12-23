<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Interval6: string
{
    case OneTime = 'one_time';
    case Scheduled = 'scheduled';
    case Variable = 'variable';
}
