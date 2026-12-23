<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Invoices\ByInvoice\AddLines\Post\Lines\Item;
use \TypedArray\TypedCollection;

final class PostInvoicesInvoiceAddLinesBodyLines extends TypedCollection
{
    protected Item $type;
}
