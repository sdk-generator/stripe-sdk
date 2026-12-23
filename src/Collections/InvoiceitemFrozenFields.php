<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\InvoiceitemFrozenFieldsItem;
use \TypedArray\TypedCollection;

final class InvoiceitemFrozenFields extends TypedCollection
{
    protected InvoiceitemFrozenFieldsItem $type;
}
