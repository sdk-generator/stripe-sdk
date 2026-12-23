<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Invoices\Post\CustomFields\Item;
use \TypedArray\TypedCollection;

final class PostInvoicesBodyCustomFields extends TypedCollection
{
    protected Item $type;
}
