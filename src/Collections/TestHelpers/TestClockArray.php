<?php

declare(strict_types=1);

namespace StripeSDK\Collections\TestHelpers;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\TestHelpers\TestClock> */
final class TestClockArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\TestHelpers\TestClock::class;
}
