<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class AccountPayoutSettings extends DTO
{
    #[Required]
    public bool $debit_negative_balances;

    #[Required]
    public TransferSchedule $schedule;

    #[Length(max: 5000), NullableField]
    public ?string $statement_descriptor;
}
