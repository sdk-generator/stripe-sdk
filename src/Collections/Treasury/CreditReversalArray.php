<?php
declare(strict_types=1);

namespace StripeSDK\Collections\Treasury;

use \StripeSDK\DTOs\Treasury\CreditReversal;
use \TypedArray\TypedCollection;

final class CreditReversalArray extends TypedCollection
{
    protected CreditReversal $type;
}
