<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\Subscriptions;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class BySubscriptionExposedId extends UriParams
{
    #[Length(max: 5000)]
    public string $subscription_exposed_id;
}
