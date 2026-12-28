<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\TestHelpers\TestClocks\ByTestClock;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class Advance extends UriParams
{
    #[Length(max: 5000)]
    public string $test_clock;
}
