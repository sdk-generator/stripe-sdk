<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Code10;

final class PostTestHelpersTreasuryInboundTransfersIdFailBodyFailureDetails extends DTO
{
    public Code10 $code;
}
