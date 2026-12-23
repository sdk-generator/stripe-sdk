<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PostCheckoutSessionsSessionBodyLineItemsItem;
use \TypedArray\TypedCollection;

final class PostCheckoutSessionsSessionBodyLineItems extends TypedCollection
{
    protected PostCheckoutSessionsSessionBodyLineItemsItem $type;
}
