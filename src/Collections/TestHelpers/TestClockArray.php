<?php
declare(strict_types=1);

namespace StripeSDK\Collections\TestHelpers;

use \StripeSDK\DTOs\TestHelpers\TestClock;
use \TypedArray\TypedCollection;

final class TestClockArray extends TypedCollection
{
    protected TestClock $type;
}
