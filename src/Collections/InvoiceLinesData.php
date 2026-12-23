<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\LineItem;
use \TypedArray\TypedCollection;

final class InvoiceLinesData extends TypedCollection
{
    protected LineItem $type;
}
