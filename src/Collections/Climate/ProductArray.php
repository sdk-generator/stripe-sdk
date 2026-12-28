<?php
declare(strict_types=1);

namespace StripeSDK\Collections\Climate;

use \StripeSDK\DTOs\Climate\Product;
use \TypedArray\TypedCollection;

final class ProductArray extends TypedCollection
{
    protected Product $type;
}
