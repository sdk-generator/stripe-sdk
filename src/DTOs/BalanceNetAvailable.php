<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class BalanceNetAvailable extends DTO
{
    #[Required]
    public int $amount;

    #[Required, Length(max: 5000)]
    public string $destination;

    public BalanceAmountBySourceType $source_types;
}
