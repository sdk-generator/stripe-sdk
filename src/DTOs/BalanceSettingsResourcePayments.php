<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BalanceSettingsResourcePayments extends DTO
{
    public ?bool $debit_negative_balances;

    public ?BalanceSettingsResourcePayouts $payouts;

    #[Required]
    public BalanceSettingsResourceSettlementTiming $settlement_timing;
}
