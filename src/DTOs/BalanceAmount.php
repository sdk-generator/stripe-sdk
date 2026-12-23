<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BalanceAmount extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public string $currency;

    public BalanceAmountBySourceType $source_types;
}
