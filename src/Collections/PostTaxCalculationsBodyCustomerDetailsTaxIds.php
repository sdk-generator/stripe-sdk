<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Tax\Calculations\Post\CustomerDetails\TaxIds\Item;
use \TypedArray\TypedCollection;

final class PostTaxCalculationsBodyCustomerDetailsTaxIds extends TypedCollection
{
    protected Item $type;
}
