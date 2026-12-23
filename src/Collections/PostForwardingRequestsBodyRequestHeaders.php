<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PostForwardingRequestsBodyRequestHeadersItem;
use \TypedArray\TypedCollection;

final class PostForwardingRequestsBodyRequestHeaders extends TypedCollection
{
    protected PostForwardingRequestsBodyRequestHeadersItem $type;
}
