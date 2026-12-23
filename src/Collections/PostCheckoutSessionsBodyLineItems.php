<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PostCheckoutSessionsBodyLineItemsItem;
use \TypedArray\TypedCollection;

final class PostCheckoutSessionsBodyLineItems extends TypedCollection
{
    protected PostCheckoutSessionsBodyLineItemsItem $type;
}
