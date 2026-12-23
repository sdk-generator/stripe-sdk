<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\Treasury\Transaction;
use \StripeSDK\Enums\Code11;

final class TreasuryOutboundTransfersResourceReturnedDetails extends DTO
{
    #[Required]
    public Code11 $code;

    #[Required]
    public string|Transaction $transaction;
}
