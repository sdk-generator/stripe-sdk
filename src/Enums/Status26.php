<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Status26: string
{
    case Active = 'active';
    case Inactive = 'inactive';
    case Rejected = 'rejected';
    case Review = 'review';
}
