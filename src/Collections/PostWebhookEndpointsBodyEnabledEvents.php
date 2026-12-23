<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\EnabledEvents;
use \TypedArray\TypedMap;

final class PostWebhookEndpointsBodyEnabledEvents extends TypedMap
{
    protected EnabledEvents $type;
}
