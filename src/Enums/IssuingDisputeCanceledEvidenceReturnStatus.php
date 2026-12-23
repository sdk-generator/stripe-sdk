<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum IssuingDisputeCanceledEvidenceReturnStatus: string
{
    case MerchantRejected = 'merchant_rejected';
    case Successful = 'successful';
}
