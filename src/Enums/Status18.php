<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Status18: string
{
    case Unverified = 'unverified';
    case Verified = 'verified';
}
