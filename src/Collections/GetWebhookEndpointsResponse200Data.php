<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\WebhookEndpoint;
use \TypedArray\TypedCollection;

final class GetWebhookEndpointsResponse200Data extends TypedCollection
{
    protected WebhookEndpoint $type;
}
