<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\BalanceSettings\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\BalanceSettings\Post\Payments\{Payouts, SettlementTiming};

final class Payments extends DTO
{
    public bool $debit_negative_balances;

    public Payouts $payouts;

    public SettlementTiming $settlement_timing;
}
