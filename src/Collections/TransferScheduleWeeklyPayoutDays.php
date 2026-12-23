<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\BalanceSettingsResourcePayoutScheduleWeeklyPayoutDaysItem;
use \TypedArray\TypedCollection;

final class TransferScheduleWeeklyPayoutDays extends TypedCollection
{
    protected BalanceSettingsResourcePayoutScheduleWeeklyPayoutDaysItem $type;
}
