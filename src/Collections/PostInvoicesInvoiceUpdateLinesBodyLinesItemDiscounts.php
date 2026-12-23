<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Invoices\ByInvoice\UpdateLines\Post\Lines\Item\Discounts\Item;
use \TypedArray\TypedCollection;

final class PostInvoicesInvoiceUpdateLinesBodyLinesItemDiscounts extends TypedCollection
{
    protected Item $type;
}
