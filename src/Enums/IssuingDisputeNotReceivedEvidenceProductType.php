<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum IssuingDisputeNotReceivedEvidenceProductType: string
{
    case Merchandise = 'merchandise';
    case Service = 'service';
}
