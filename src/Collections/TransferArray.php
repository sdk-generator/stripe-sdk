<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Transfer;
use \TypedArray\TypedCollection;

final class TransferArray extends TypedCollection
{
    protected Transfer $type;
}
