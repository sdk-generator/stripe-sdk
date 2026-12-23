<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\TransferScheduleWeeklyPayoutDays as TransferScheduleWeeklyPayoutDays2;
use \TypedArray\TypedCollection;

final class TransferScheduleWeeklyPayoutDays extends TypedCollection
{
    protected TransferScheduleWeeklyPayoutDays2 $type;
}
