<?php
declare(strict_types=1);

namespace StripeSDK\Collections\Terminal;

use \StripeSDK\DTOs\Terminal\Reader;
use \TypedArray\TypedCollection;

final class ReaderArray extends TypedCollection
{
    protected Reader $type;
}
