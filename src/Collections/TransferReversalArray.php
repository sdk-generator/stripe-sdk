<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\TransferReversal;
use \TypedArray\TypedCollection;

final class TransferReversalArray extends TypedCollection
{
    protected TransferReversal $type;
}
