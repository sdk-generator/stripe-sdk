<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Invoiceitems\Post\Discounts\Item;
use \TypedArray\TypedCollection;

final class PostInvoiceitemsBodyDiscounts extends TypedCollection
{
    protected Item $type;
}
