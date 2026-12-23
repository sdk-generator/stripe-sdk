<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum TaxIdVerificationStatus: string
{
    case Pending = 'pending';
    case Unavailable = 'unavailable';
    case Unverified = 'unverified';
    case Verified = 'verified';
}
