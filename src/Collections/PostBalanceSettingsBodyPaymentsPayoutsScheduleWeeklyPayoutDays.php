<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\WeeklyPayoutDays;
use \TypedArray\TypedMap;

final class PostBalanceSettingsBodyPaymentsPayoutsScheduleWeeklyPayoutDays extends TypedMap
{
    protected WeeklyPayoutDays $type;
}
