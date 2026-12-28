<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\Subscriptions\BySubscription;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class Migrate extends UriParams
{
    #[Length(max: 5000)]
    public string $subscription;
}
