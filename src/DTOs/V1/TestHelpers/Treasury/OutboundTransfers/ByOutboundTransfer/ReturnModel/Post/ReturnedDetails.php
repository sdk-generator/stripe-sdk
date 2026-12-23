<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Treasury\OutboundTransfers\ByOutboundTransfer\ReturnModel\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\TestHelpers\Treasury\OutboundTransfers\ByOutboundTransfer\ReturnModel\Post\ReturnedDetailsCode;

final class ReturnedDetails extends DTO
{
    public ReturnedDetailsCode $code;
}
