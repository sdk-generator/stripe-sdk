<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Invoices\ByInvoice\Lines\ByLineItemId\Post;

use \StripeSDK\DTOs\V1\Invoices\ByInvoice\Lines\ByLineItemId\Post\TaxAmounts\Item;
use \TypedArray\TypedCollection;

final class TaxAmounts extends TypedCollection
{
    protected Item $type;
}
