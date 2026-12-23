<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\ForwardingRequest;
use \TypedArray\TypedCollection;

final class GetForwardingRequestsResponse200Data extends TypedCollection
{
    protected ForwardingRequest $type;
}
