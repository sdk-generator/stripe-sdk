<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Settings;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Settings\Payouts\Schedule;

final class Payouts extends DTO
{
    public bool $debit_negative_balances;

    public Schedule $schedule;

    #[Length(max: 22)]
    public string $statement_descriptor;
}
