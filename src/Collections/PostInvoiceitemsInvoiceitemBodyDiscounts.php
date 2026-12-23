<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Invoiceitems\ByInvoiceitem\Post\Discounts\Item;
use \TypedArray\TypedCollection;

final class PostInvoiceitemsInvoiceitemBodyDiscounts extends TypedCollection
{
    protected Item $type;
}
