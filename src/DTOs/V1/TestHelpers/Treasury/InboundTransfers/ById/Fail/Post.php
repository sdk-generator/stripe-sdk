<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Treasury\InboundTransfers\ById\Fail;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\TestHelpers\Treasury\InboundTransfers\ById\Fail\Post\FailureDetails;

final class Post extends DTO
{
    public StringMap $expand;

    public FailureDetails $failure_details;
}
