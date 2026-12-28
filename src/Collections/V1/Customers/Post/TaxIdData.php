<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Customers\Post;

use \StripeSDK\DTOs\V1\Customers\Post\TaxIdData\Item;
use \TypedArray\TypedCollection;

final class TaxIdData extends TypedCollection
{
    protected Item $type;
}
