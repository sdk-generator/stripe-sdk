<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\WeeklyPayoutDays;
use \TypedArray\TypedCollection;

final class TransferScheduleWeeklyPayoutDays extends TypedCollection
{
    protected WeeklyPayoutDays $type;
}
