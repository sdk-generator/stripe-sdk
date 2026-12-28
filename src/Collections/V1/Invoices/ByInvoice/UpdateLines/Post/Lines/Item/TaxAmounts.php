<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Invoices\ByInvoice\UpdateLines\Post\Lines\Item;

use \StripeSDK\DTOs\V1\Invoices\ByInvoice\UpdateLines\Post\Lines\Item\TaxAmounts\Item;
use \TypedArray\TypedCollection;

final class TaxAmounts extends TypedCollection
{
    protected Item $type;
}
