<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Item;
use \TypedArray\TypedCollection;

final class CheckoutSessionLineItemsData extends TypedCollection
{
    protected Item $type;
}
