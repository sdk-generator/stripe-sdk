<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\InvoiceitemFrozenFields as InvoiceitemFrozenFields2;
use \TypedArray\TypedCollection;

final class InvoiceitemFrozenFields extends TypedCollection
{
    protected InvoiceitemFrozenFields2 $type;
}
