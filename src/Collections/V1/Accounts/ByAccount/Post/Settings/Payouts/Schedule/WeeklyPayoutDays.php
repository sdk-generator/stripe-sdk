<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Accounts\ByAccount\Post\Settings\Payouts\Schedule;

use \StripeSDK\Enums\BalanceSettingsResourcePayoutScheduleWeeklyPayoutDays;
use \TypedArray\TypedMap;

final class WeeklyPayoutDays extends TypedMap
{
    protected BalanceSettingsResourcePayoutScheduleWeeklyPayoutDays $type;
}
