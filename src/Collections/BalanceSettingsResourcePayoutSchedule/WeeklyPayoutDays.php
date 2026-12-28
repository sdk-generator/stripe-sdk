<?php
declare(strict_types=1);

namespace StripeSDK\Collections\BalanceSettingsResourcePayoutSchedule;

use \StripeSDK\Enums\BalanceSettingsResourcePayoutScheduleWeeklyPayoutDays;
use \TypedArray\TypedCollection;

final class WeeklyPayoutDays extends TypedCollection
{
    protected BalanceSettingsResourcePayoutScheduleWeeklyPayoutDays $type;
}
