<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Treasury\DebitReversal;
use \TypedArray\TypedCollection;

final class GetTreasuryDebitReversalsResponse200Data extends TypedCollection
{
    protected DebitReversal $type;
}
