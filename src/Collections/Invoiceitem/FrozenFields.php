<?php
declare(strict_types=1);

namespace StripeSDK\Collections\Invoiceitem;

use \StripeSDK\Enums\InvoiceitemFrozenFields;
use \TypedArray\TypedCollection;

final class FrozenFields extends TypedCollection
{
    protected InvoiceitemFrozenFields $type;
}
