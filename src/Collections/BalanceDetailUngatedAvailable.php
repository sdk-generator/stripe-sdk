<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\BalanceAmount;
use \TypedArray\TypedCollection;

final class BalanceDetailUngatedAvailable extends TypedCollection
{
    protected BalanceAmount $type;
}
