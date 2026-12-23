<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Status22: string
{
    case Closed = 'closed';
    case Expired = 'expired';
    case Pending = 'pending';
    case Reversed = 'reversed';
}
