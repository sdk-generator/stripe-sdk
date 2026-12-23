<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum GelatoSelfieReportStatus: string
{
    case Unverified = 'unverified';
    case Verified = 'verified';
}
