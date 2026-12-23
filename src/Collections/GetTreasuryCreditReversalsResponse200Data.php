<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Treasury\CreditReversal;
use \TypedArray\TypedCollection;

final class GetTreasuryCreditReversalsResponse200Data extends TypedCollection
{
    protected CreditReversal $type;
}
