<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\BalanceSettings\Post\Payments;

/**
 * settlement_timing
 */
final class SettlementTimingDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\BalanceSettings\Post\Payments\SettlementTiming\DaysOverrideDTO $delay_days_override;
    public \StripeSDK\DTOs\V1\BalanceSettings\Post\Payments\SettlementTiming\StartDayDTO $start_of_day;
}
