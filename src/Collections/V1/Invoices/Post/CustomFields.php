<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Invoices\Post;

use \StripeSDK\DTOs\V1\Invoices\Post\CustomFields\Item;
use \TypedArray\TypedCollection;

final class CustomFields extends TypedCollection
{
    protected Item $type;
}
