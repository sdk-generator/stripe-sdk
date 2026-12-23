<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\BalanceAmount;
use \TypedArray\TypedCollection;

final class BalanceDetailUngatedAvailable extends TypedCollection
{
    protected BalanceAmount $type;
}
