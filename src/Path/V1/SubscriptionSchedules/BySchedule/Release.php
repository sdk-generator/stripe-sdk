<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\SubscriptionSchedules\BySchedule;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class Release extends UriParams
{
    #[Length(max: 5000)]
    public string $schedule;
}
