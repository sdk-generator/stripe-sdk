<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Invoices\ByInvoice\RemoveLines\Post\Lines\Item;
use \TypedArray\TypedCollection;

final class PostInvoicesInvoiceRemoveLinesBodyLines extends TypedCollection
{
    protected Item $type;
}
