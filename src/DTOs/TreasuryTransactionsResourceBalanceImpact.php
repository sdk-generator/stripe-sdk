<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TreasuryTransactionsResourceBalanceImpact extends DTO
{
    #[Required]
    public int $cash;

    #[Required]
    public int $inbound_pending;

    #[Required]
    public int $outbound_pending;
}
