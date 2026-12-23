<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PostInvoicesBodyDiscountsItem;
use \TypedArray\TypedCollection;

final class PostInvoicesBodyDiscounts extends TypedCollection
{
    protected PostInvoicesBodyDiscountsItem $type;
}
