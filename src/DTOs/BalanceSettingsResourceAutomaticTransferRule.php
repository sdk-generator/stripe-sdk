<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\BalanceSettingsResourceAutomaticTransferRuleType;

final class BalanceSettingsResourceAutomaticTransferRule extends DTO
{
    #[Required, Length(max: 5000)]
    public string $payout_method;

    public ?int $transfer_up_to_amount;

    #[Required]
    public BalanceSettingsResourceAutomaticTransferRuleType $type;
}
