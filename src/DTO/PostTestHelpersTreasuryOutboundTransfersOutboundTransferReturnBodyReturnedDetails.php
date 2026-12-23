<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Code11;

final class PostTestHelpersTreasuryOutboundTransfersOutboundTransferReturnBodyReturnedDetails extends DTO
{
    public Code11 $code;
}
