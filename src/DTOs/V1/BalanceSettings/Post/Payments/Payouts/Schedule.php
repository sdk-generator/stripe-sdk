<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\BalanceSettings\Post\Payments\Payouts;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{IntegerMap, PostBalanceSettingsBodyPaymentsPayoutsScheduleWeeklyPayoutDays};
use \StripeSDK\Enums\V1\BalanceSettings\Post\Payments\Payouts\ScheduleInterval;

final class Schedule extends DTO
{
    public ScheduleInterval $interval;

    public IntegerMap $monthly_payout_days;

    public PostBalanceSettingsBodyPaymentsPayoutsScheduleWeeklyPayoutDays $weekly_payout_days;
}
