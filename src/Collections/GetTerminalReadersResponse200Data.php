<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Terminal\Reader;
use \TypedArray\TypedCollection;

final class GetTerminalReadersResponse200Data extends TypedCollection
{
    protected Reader $type;
}
