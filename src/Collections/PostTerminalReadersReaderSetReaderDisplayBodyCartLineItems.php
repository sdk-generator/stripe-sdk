<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Terminal\Readers\ByReader\SetReaderDisplay\Post\Cart\LineItems\Item;
use \TypedArray\TypedCollection;

final class PostTerminalReadersReaderSetReaderDisplayBodyCartLineItems extends TypedCollection
{
    protected Item $type;
}
