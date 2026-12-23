<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Status29: string
{
    case Expired = 'expired';
    case Pending = 'pending';
    case Rejected = 'rejected';
    case Undeliverable = 'undeliverable';
    case Verified = 'verified';
}
