<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Climate\Supplier;
use \TypedArray\TypedCollection;

final class GetClimateSuppliersResponse200Data extends TypedCollection
{
    protected Supplier $type;
}
