<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\BalanceNetAvailableArray;

final class BalanceAmountNet extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public string $currency;

    public BalanceNetAvailableArray $net_available;

    public BalanceAmountBySourceType $source_types;
}
