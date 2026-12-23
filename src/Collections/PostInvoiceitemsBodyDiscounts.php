<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PostInvoiceitemsBodyDiscountsItem;
use \TypedArray\TypedCollection;

final class PostInvoiceitemsBodyDiscounts extends TypedCollection
{
    protected PostInvoiceitemsBodyDiscountsItem $type;
}
