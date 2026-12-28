<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\WebhookEndpoints\Post;

use \StripeSDK\Enums\V1\WebhookEndpoints\PostEnabledEvents;
use \TypedArray\TypedMap;

final class EnabledEvents extends TypedMap
{
    protected PostEnabledEvents $type;
}
