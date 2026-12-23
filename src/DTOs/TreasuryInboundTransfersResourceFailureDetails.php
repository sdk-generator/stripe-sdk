<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\TreasuryInboundTransfersResourceFailureDetailsCode;

final class TreasuryInboundTransfersResourceFailureDetails extends DTO
{
    #[Required]
    public TreasuryInboundTransfersResourceFailureDetailsCode $code;
}
