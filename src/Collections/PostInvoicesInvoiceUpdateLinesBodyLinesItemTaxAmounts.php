<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Invoices\ByInvoice\UpdateLines\Post\Lines\Item\TaxAmounts\Item;
use \TypedArray\TypedCollection;

final class PostInvoicesInvoiceUpdateLinesBodyLinesItemTaxAmounts extends TypedCollection
{
    protected Item $type;
}
