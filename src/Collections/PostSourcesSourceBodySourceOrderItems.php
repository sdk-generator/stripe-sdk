<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Sources\BySource\Post\SourceOrder\Items\Item;
use \TypedArray\TypedCollection;

final class PostSourcesSourceBodySourceOrderItems extends TypedCollection
{
    protected Item $type;
}
