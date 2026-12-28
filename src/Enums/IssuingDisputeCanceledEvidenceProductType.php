<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum IssuingDisputeCanceledEvidenceProductType: string
{
    case Merchandise = 'merchandise';
    case Service = 'service';
}
