<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Status8: string
{
    case Complete = 'complete';
    case Pending = 'pending';
}
