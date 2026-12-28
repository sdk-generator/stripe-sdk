<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\IntegerMap;
use \StripeSDK\Collections\BalanceSettingsResourcePayouts\AutomaticTransferRulesByCurrency;
use \StripeSDK\Enums\BalanceSettingsResourcePayoutsStatus;

final class BalanceSettingsResourcePayouts extends DTO
{
    public ?AutomaticTransferRulesByCurrency $automatic_transfer_rules_by_currency;

    public ?IntegerMap $minimum_balance_by_currency;

    public ?BalanceSettingsResourcePayoutSchedule $schedule;

    #[Length(max: 5000), NullableField]
    public ?string $statement_descriptor;

    #[Required]
    public BalanceSettingsResourcePayoutsStatus $status;
}
