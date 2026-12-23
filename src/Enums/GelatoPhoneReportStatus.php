<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum GelatoPhoneReportStatus: string
{
    case Unverified = 'unverified';
    case Verified = 'verified';
}
