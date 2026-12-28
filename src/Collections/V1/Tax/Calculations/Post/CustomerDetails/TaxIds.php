<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Tax\Calculations\Post\CustomerDetails;

use \StripeSDK\DTOs\V1\Tax\Calculations\Post\CustomerDetails\TaxIds\Item;
use \TypedArray\TypedCollection;

final class TaxIds extends TypedCollection
{
    protected Item $type;
}
