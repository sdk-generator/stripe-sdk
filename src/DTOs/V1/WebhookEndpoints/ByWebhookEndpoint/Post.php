<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\WebhookEndpoints\ByWebhookEndpoint;

use \stdClass;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostWebhookEndpointsWebhookEndpointBodyEnabledEvents, StringMap};

final class Post extends DTO
{
    public string $description;

    public bool $disabled;

    public PostWebhookEndpointsWebhookEndpointBodyEnabledEvents $enabled_events;

    public StringMap $expand;

    public string|stdClass $metadata;

    public string $url;
}
