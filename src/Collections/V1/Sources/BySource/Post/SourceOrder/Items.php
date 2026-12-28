<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Sources\BySource\Post\SourceOrder;

use \StripeSDK\DTOs\V1\Sources\BySource\Post\SourceOrder\Items\Item;
use \TypedArray\TypedCollection;

final class Items extends TypedCollection
{
    protected Item $type;
}
