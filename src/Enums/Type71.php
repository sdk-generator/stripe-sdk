<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Type71: string
{
    case Error = 'error';
    case Pending = 'pending';
    case RequiresAction = 'requires_action';
    case Scheduled = 'scheduled';
    case Succeeded = 'succeeded';
}
