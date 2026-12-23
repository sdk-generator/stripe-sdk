<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Terminal\Readers\ByReader\CollectInputs\Post\Inputs\Item;
use \TypedArray\TypedCollection;

final class PostTerminalReadersReaderCollectInputsBodyInputs extends TypedCollection
{
    protected Item $type;
}
