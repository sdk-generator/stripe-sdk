<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\InvoiceItems\Item\Discounts\Item;
use \TypedArray\TypedCollection;

final class PostInvoicesCreatePreviewBodyInvoiceItemsItemDiscounts extends TypedCollection
{
    protected Item $type;
}
