<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\CreditNotes\Post;

use \StripeSDK\DTOs\V1\CreditNotes\Post\Refunds\Item;
use \TypedArray\TypedCollection;

final class Refunds extends TypedCollection
{
    protected Item $type;
}
