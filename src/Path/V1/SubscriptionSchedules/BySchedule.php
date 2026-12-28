<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\SubscriptionSchedules;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class BySchedule extends UriParams
{
    #[Length(max: 5000)]
    public string $schedule;
}
