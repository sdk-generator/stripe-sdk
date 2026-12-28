<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\CreditNotes\Post;

use \StripeSDK\DTOs\V1\CreditNotes\Post\Lines\Item;
use \TypedArray\TypedCollection;

final class Lines extends TypedCollection
{
    protected Item $type;
}
