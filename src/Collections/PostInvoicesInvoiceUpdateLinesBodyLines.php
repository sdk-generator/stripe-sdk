<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Invoices\ByInvoice\UpdateLines\Post\Lines\Item;
use \TypedArray\TypedCollection;

final class PostInvoicesInvoiceUpdateLinesBodyLines extends TypedCollection
{
    protected Item $type;
}
