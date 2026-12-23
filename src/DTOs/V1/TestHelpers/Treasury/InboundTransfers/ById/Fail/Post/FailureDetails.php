<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Treasury\InboundTransfers\ById\Fail\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\TestHelpers\Treasury\InboundTransfers\ById\Fail\Post\FailureDetailsCode;

final class FailureDetails extends DTO
{
    public FailureDetailsCode $code;
}
