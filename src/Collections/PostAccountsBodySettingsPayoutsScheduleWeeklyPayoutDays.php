<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\Accounts\Post\Settings\Payouts\ScheduleWeeklyPayoutDays;
use \TypedArray\TypedMap;

final class PostAccountsBodySettingsPayoutsScheduleWeeklyPayoutDays extends TypedMap
{
    protected ScheduleWeeklyPayoutDays $type;
}
