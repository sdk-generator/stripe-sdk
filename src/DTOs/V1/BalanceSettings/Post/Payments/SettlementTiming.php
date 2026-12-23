<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\BalanceSettings\Post\Payments;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\BalanceSettings\Post\Payments\SettlementTiming\StartOfDay\Option1;

final class SettlementTiming extends DTO
{
    public int|string $delay_days_override;

    public string|Option1 $start_of_day;
}
