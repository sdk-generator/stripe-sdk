<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum GelatoDocumentReportStatus: string
{
    case Unverified = 'unverified';
    case Verified = 'verified';
}
