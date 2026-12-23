<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Status38: string
{
    case Active = 'active';
    case Expired = 'expired';
    case Scheduled = 'scheduled';
}
