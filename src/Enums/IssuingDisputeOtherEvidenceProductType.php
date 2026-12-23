<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum IssuingDisputeOtherEvidenceProductType: string
{
    case Merchandise = 'merchandise';
    case Service = 'service';
}
