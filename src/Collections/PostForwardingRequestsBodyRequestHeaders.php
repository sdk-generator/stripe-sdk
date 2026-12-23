<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Forwarding\Requests\Post\Request\Headers\Item;
use \TypedArray\TypedCollection;

final class PostForwardingRequestsBodyRequestHeaders extends TypedCollection
{
    protected Item $type;
}
