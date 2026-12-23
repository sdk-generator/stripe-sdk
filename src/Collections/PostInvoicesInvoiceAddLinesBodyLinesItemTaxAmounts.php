<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Invoices\ByInvoice\AddLines\Post\Lines\Item\TaxAmounts\Item;
use \TypedArray\TypedCollection;

final class PostInvoicesInvoiceAddLinesBodyLinesItemTaxAmounts extends TypedCollection
{
    protected Item $type;
}
