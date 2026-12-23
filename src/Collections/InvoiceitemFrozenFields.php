<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\FrozenFields;
use \TypedArray\TypedCollection;

final class InvoiceitemFrozenFields extends TypedCollection
{
    protected FrozenFields $type;
}
