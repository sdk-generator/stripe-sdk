<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\PostWebhookEndpointsBodyEnabledEventsItem;
use \TypedArray\TypedMap;

final class PostWebhookEndpointsWebhookEndpointBodyEnabledEvents extends TypedMap
{
    protected PostWebhookEndpointsBodyEnabledEventsItem $type;
}
