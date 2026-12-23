<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Sources\Post\SourceOrder\Items\Item;
use \TypedArray\TypedCollection;

final class PostSourcesBodySourceOrderItems extends TypedCollection
{
    protected Item $type;
}
