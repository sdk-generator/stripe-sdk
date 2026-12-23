<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Treasury\InboundTransfers\ById\Fail\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Code10;

final class FailureDetails extends DTO
{
    public Code10 $code;
}
