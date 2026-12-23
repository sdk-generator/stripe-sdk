<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Forwarding\Request;
use \TypedArray\TypedCollection;

final class GetForwardingRequestsResponse200Data extends TypedCollection
{
    protected Request $type;
}
