<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\IntegerMap;

final class TreasuryFinancialAccountsResourceBalance extends DTO
{
    #[Required]
    public IntegerMap $cash;

    #[Required]
    public IntegerMap $inbound_pending;

    #[Required]
    public IntegerMap $outbound_pending;
}
