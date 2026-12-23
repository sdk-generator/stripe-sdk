<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum IssuingDisputeMerchandiseNotAsDescribedEvidenceReturnStatus: string
{
    case MerchantRejected = 'merchant_rejected';
    case Successful = 'successful';
}
