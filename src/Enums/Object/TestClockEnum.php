<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Object;

/**
 * String representing the object's type. Objects of the same type share the same value.
 *
 * Used by:
 * - deleted_test_helpers.test_clock.Object
 * - test_helpers.test_clock.Object
 */
enum TestClockEnum: string
{
    case TestHelperstestClock = 'test_helpers.test_clock';
}
