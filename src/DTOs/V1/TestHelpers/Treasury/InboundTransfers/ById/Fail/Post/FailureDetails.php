<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Treasury\InboundTransfers\ById\Fail\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\TreasuryInboundTransfersResourceFailureDetailsCode;

final class FailureDetails extends DTO
{
    public TreasuryInboundTransfersResourceFailureDetailsCode $code;
}
