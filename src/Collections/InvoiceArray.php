<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Invoice;
use \TypedArray\TypedCollection;

final class InvoiceArray extends TypedCollection
{
    protected Invoice $type;
}
