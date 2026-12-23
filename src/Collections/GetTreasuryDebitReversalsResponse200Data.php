<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\TreasuryDebitReversal;
use \TypedArray\TypedCollection;

final class GetTreasuryDebitReversalsResponse200Data extends TypedCollection
{
    protected TreasuryDebitReversal $type;
}
