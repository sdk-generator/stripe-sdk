<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\ScheduledQueryRun;
use \TypedArray\TypedCollection;

final class ScheduledQueryRunArray extends TypedCollection
{
    protected ScheduledQueryRun $type;
}
