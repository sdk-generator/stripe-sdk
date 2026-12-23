<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\WebhookEndpoints\ByWebhookEndpoint\PostEnabledEvents;
use \TypedArray\TypedMap;

final class PostWebhookEndpointsWebhookEndpointBodyEnabledEvents extends TypedMap
{
    protected PostEnabledEvents $type;
}
