<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\TaxCode;
use \TypedArray\TypedCollection;

final class TaxCodeArray extends TypedCollection
{
    protected TaxCode $type;
}
