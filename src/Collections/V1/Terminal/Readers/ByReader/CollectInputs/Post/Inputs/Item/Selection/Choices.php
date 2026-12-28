<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Terminal\Readers\ByReader\CollectInputs\Post\Inputs\Item\Selection;

use \StripeSDK\DTOs\V1\Terminal\Readers\ByReader\CollectInputs\Post\Inputs\Item\Selection\Choices\Item;
use \TypedArray\TypedCollection;

final class Choices extends TypedCollection
{
    protected Item $type;
}
