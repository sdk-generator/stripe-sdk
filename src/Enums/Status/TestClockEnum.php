<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Status;

/**
 * The status of the Test Clock.
 *
 * Used by:
 * - test_helpers.test_clock.Status
 */
enum TestClockEnum: string
{
    case Advancing = 'advancing';
    case InternalFailure = 'internal_failure';
    case Ready = 'ready';
}
