<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\BalanceSettings\Post\Payments\Payouts\ScheduleWeeklyPayoutDays;
use \TypedArray\TypedMap;

final class PostBalanceSettingsBodyPaymentsPayoutsScheduleWeeklyPayoutDays extends TypedMap
{
    protected ScheduleWeeklyPayoutDays $type;
}
