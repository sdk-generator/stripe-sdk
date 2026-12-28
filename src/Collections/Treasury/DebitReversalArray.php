<?php
declare(strict_types=1);

namespace StripeSDK\Collections\Treasury;

use \StripeSDK\DTOs\Treasury\DebitReversal;
use \TypedArray\TypedCollection;

final class DebitReversalArray extends TypedCollection
{
    protected DebitReversal $type;
}
