<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostBalanceSettingsBodyPaymentsSettlementTiming extends DTO
{
    public int|string $delay_days_override;

    public string|PostBalanceSettingsBodyPaymentsSettlementTimingStartOfDayOption1 $start_of_day;
}
