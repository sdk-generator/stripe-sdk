<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Terminal\Readers\ByReader\CollectInputs\Post;

use \StripeSDK\DTOs\V1\Terminal\Readers\ByReader\CollectInputs\Post\Inputs\Item;
use \TypedArray\TypedCollection;

final class Inputs extends TypedCollection
{
    protected Item $type;
}
