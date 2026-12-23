<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\WebhookEndpoints\PostEnabledEvents;
use \TypedArray\TypedMap;

final class PostWebhookEndpointsBodyEnabledEvents extends TypedMap
{
    protected PostEnabledEvents $type;
}
