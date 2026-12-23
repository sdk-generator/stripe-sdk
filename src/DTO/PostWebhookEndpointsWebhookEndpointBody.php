<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostWebhookEndpointsWebhookEndpointBodyEnabledEvents, StringMap};

final class PostWebhookEndpointsWebhookEndpointBody extends DTO
{
    public string $description;

    public bool $disabled;

    public PostWebhookEndpointsWebhookEndpointBodyEnabledEvents $enabled_events;

    public StringMap $expand;

    public string|stdClass $metadata;

    public string $url;
}
