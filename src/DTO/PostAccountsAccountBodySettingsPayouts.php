<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class PostAccountsAccountBodySettingsPayouts extends DTO
{
    public bool $debit_negative_balances;

    public PostAccountsAccountBodySettingsPayoutsSchedule $schedule;

    #[Length(max: 22)]
    public string $statement_descriptor;
}
