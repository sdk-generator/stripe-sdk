<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Forwarding\Requests\Post\Request;

use \StripeSDK\DTOs\V1\Forwarding\Requests\Post\Request\Headers\Item;
use \TypedArray\TypedCollection;

final class Headers extends TypedCollection
{
    protected Item $type;
}
