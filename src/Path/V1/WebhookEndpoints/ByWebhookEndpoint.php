<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\WebhookEndpoints;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class ByWebhookEndpoint extends UriParams
{
    #[Length(max: 5000)]
    public string $webhook_endpoint;
}
