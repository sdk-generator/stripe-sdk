<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\Integers;
use \StripeSDK\Collections\TransferSchedule\WeeklyPayoutDays;

final class TransferSchedule extends DTO
{
    #[Required]
    public int $delay_days;

    #[Required, Length(max: 5000)]
    public string $interval;

    public int $monthly_anchor;

    public Integers $monthly_payout_days;

    #[Length(max: 5000)]
    public string $weekly_anchor;

    public WeeklyPayoutDays $weekly_payout_days;
}
