<?php
declare(strict_types=1);

namespace StripeSDK\Collections\Climate;

use \StripeSDK\DTOs\Climate\Supplier;
use \TypedArray\TypedCollection;

final class SupplierArray extends TypedCollection
{
    protected Supplier $type;
}
