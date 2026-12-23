<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PostCheckoutSessionsBodyOptionalItemsItem;
use \TypedArray\TypedCollection;

final class PostCheckoutSessionsBodyOptionalItems extends TypedCollection
{
    protected PostCheckoutSessionsBodyOptionalItemsItem $type;
}
