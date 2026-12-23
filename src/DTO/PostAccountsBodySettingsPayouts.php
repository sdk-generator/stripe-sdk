<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class PostAccountsBodySettingsPayouts extends DTO
{
    public bool $debit_negative_balances;

    public PostAccountsBodySettingsPayoutsSchedule $schedule;

    #[Length(max: 22)]
    public string $statement_descriptor;
}
