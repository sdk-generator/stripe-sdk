<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\Post\Settings\Payouts;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{IntegerMap, PostAccountsBodySettingsPayoutsScheduleWeeklyPayoutDays};
use \StripeSDK\Enums\V1\Accounts\Post\Settings\Payouts\{ScheduleInterval, ScheduleWeeklyAnchor};

final class Schedule extends DTO
{
    public string|int $delay_days;

    #[Length(max: 5000)]
    public ScheduleInterval $interval;

    public int $monthly_anchor;

    public IntegerMap $monthly_payout_days;

    #[Length(max: 5000)]
    public ScheduleWeeklyAnchor $weekly_anchor;

    public PostAccountsBodySettingsPayoutsScheduleWeeklyPayoutDays $weekly_payout_days;
}
