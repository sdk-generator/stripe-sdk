<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BalanceSettingsResourceSettlementTiming extends DTO
{
    #[Required]
    public int $delay_days;

    public int $delay_days_override;

    public ?BalanceSettingsResourceStartOfDay $start_of_day;
}
