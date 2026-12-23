<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Climate\Supplier;
use \TypedArray\TypedCollection;

final class ClimateProductSuppliers extends TypedCollection
{
    protected Supplier $type;
}
