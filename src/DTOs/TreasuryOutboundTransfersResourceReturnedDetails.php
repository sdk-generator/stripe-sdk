<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\Treasury\Transaction;
use \StripeSDK\Enums\TreasuryOutboundTransfersResourceReturnedDetailsCode;

final class TreasuryOutboundTransfersResourceReturnedDetails extends DTO
{
    #[Required]
    public TreasuryOutboundTransfersResourceReturnedDetailsCode $code;

    #[Required]
    public string|Transaction $transaction;
}
