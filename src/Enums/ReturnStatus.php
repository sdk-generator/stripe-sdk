<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum ReturnStatus: string
{
    case MerchantRejected = 'merchant_rejected';
    case Successful = 'successful';
}
