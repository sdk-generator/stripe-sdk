<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Customers\Post\TaxIdData\Item;
use \TypedArray\TypedCollection;

final class PostCustomersBodyTaxIdData extends TypedCollection
{
    protected Item $type;
}
