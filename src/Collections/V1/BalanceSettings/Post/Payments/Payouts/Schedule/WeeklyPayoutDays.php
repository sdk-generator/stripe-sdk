<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\BalanceSettings\Post\Payments\Payouts\Schedule;

use \StripeSDK\Enums\BalanceSettingsResourcePayoutScheduleWeeklyPayoutDays;
use \TypedArray\TypedMap;

final class WeeklyPayoutDays extends TypedMap
{
    protected BalanceSettingsResourcePayoutScheduleWeeklyPayoutDays $type;
}
