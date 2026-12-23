<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum GelatoDocumentReportSex: string
{
    case Redacted = '[redacted]';
    case Female = 'female';
    case Male = 'male';
    case Unknown = 'unknown';
}
