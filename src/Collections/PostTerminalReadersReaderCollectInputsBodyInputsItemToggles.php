<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Terminal\Readers\ByReader\CollectInputs\Post\Inputs\Item\Toggles\Item;
use \TypedArray\TypedCollection;

final class PostTerminalReadersReaderCollectInputsBodyInputsItemToggles extends TypedCollection
{
    protected Item $type;
}
