<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Invoices\Post\Discounts\Item;
use \TypedArray\TypedCollection;

final class PostInvoicesBodyDiscounts extends TypedCollection
{
    protected Item $type;
}
