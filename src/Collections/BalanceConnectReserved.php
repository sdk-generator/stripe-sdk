<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\BalanceAmount;
use \TypedArray\TypedCollection;

final class BalanceConnectReserved extends TypedCollection
{
    protected BalanceAmount $type;
}
