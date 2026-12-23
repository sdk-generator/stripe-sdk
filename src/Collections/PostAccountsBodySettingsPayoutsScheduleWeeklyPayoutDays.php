<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\BalanceSettingsResourcePayoutScheduleWeeklyPayoutDaysItem;
use \TypedArray\TypedMap;

final class PostAccountsBodySettingsPayoutsScheduleWeeklyPayoutDays extends TypedMap
{
    protected BalanceSettingsResourcePayoutScheduleWeeklyPayoutDaysItem $type;
}
