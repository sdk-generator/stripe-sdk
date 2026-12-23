<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Invoices\ByInvoice\Post\Discounts\Item;
use \TypedArray\TypedCollection;

final class PostInvoicesInvoiceBodyDiscounts extends TypedCollection
{
    protected Item $type;
}
