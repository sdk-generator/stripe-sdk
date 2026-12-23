<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Invoices\ByInvoice\Lines\ByLineItemId\Post\TaxAmounts\Item;
use \TypedArray\TypedCollection;

final class PostInvoicesInvoiceLinesLineItemIdBodyTaxAmounts extends TypedCollection
{
    protected Item $type;
}
