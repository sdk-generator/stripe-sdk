<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class PostBalanceSettingsBodyPaymentsPayouts extends DTO
{
    public string|stdClass $automatic_transfer_rules_by_currency;

    public string|stdClass $minimum_balance_by_currency;

    public PostBalanceSettingsBodyPaymentsPayoutsSchedule $schedule;

    #[Length(max: 22)]
    public string $statement_descriptor;
}
