<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\BalanceSettings\Post\Payments;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\BalanceSettings\Post\Payments\Payouts\Schedule;

final class Payouts extends DTO
{
    public string|stdClass $automatic_transfer_rules_by_currency;

    public string|stdClass $minimum_balance_by_currency;

    public Schedule $schedule;

    #[Length(max: 22)]
    public string $statement_descriptor;
}
