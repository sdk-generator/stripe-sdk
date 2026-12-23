<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Issuing\Disputes\ByDispute\Post\Evidence\MerchandiseNotAsDescribed;

enum Option1ReturnStatus: string
{
    case Valuee3b0c44298fc = '';
    case MerchantRejected = 'merchant_rejected';
    case Successful = 'successful';
}
