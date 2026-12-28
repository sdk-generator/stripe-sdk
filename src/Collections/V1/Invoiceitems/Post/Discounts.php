<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Invoiceitems\Post;

use \StripeSDK\DTOs\V1\Invoiceitems\Post\Discounts\Item;
use \TypedArray\TypedCollection;

final class Discounts extends TypedCollection
{
    protected Item $type;
}
