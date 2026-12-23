<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Issuing\Authorizations\Get;

enum QueryStatus: string
{
    case Closed = 'closed';
    case Expired = 'expired';
    case Pending = 'pending';
    case Reversed = 'reversed';
}
