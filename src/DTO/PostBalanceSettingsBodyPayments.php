<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostBalanceSettingsBodyPayments extends DTO
{
    public bool $debit_negative_balances;

    public PostBalanceSettingsBodyPaymentsPayouts $payouts;

    public PostBalanceSettingsBodyPaymentsSettlementTiming $settlement_timing;
}
