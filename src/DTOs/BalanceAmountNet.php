<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\BalanceAmountNetNetAvailable;

final class BalanceAmountNet extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public string $currency;

    public BalanceAmountNetNetAvailable $net_available;

    public BalanceAmountBySourceType $source_types;
}
