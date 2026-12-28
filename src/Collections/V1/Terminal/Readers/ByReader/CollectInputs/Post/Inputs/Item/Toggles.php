<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Terminal\Readers\ByReader\CollectInputs\Post\Inputs\Item;

use \StripeSDK\DTOs\V1\Terminal\Readers\ByReader\CollectInputs\Post\Inputs\Item\Toggles\Item;
use \TypedArray\TypedCollection;

final class Toggles extends TypedCollection
{
    protected Item $type;
}
