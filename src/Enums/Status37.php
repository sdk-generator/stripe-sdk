<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Status37: string
{
    case Active = 'active';
    case Canceled = 'canceled';
    case Completed = 'completed';
    case NotStarted = 'not_started';
    case Released = 'released';
}
