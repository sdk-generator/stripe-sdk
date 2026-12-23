<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Treasury\OutboundTransfers\ByOutboundTransfer\ReturnModel;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\TestHelpers\Treasury\OutboundTransfers\ByOutboundTransfer\ReturnModel\Post\ReturnedDetails;

final class Post extends DTO
{
    public StringMap $expand;

    public ReturnedDetails $returned_details;
}
