<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Settings\Payouts;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{IntegerMap, PostAccountsAccountBodySettingsPayoutsScheduleWeeklyPayoutDays};
use \StripeSDK\Enums\{Interval, WeeklyAnchor};

final class Schedule extends DTO
{
    public string|int $delay_days;

    #[Length(max: 5000)]
    public Interval $interval;

    public int $monthly_anchor;

    public IntegerMap $monthly_payout_days;

    #[Length(max: 5000)]
    public WeeklyAnchor $weekly_anchor;

    public PostAccountsAccountBodySettingsPayoutsScheduleWeeklyPayoutDays $weekly_payout_days;
}
