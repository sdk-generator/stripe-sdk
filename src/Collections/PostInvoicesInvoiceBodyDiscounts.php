<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PostInvoicesInvoiceBodyDiscountsItem;
use \TypedArray\TypedCollection;

final class PostInvoicesInvoiceBodyDiscounts extends TypedCollection
{
    protected PostInvoicesInvoiceBodyDiscountsItem $type;
}
