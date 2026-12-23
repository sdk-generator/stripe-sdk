<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum GelatoEmailReportStatus: string
{
    case Unverified = 'unverified';
    case Verified = 'verified';
}
