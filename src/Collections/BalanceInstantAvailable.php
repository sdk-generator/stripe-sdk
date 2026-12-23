<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\BalanceAmountNet;
use \TypedArray\TypedCollection;

final class BalanceInstantAvailable extends TypedCollection
{
    protected BalanceAmountNet $type;
}
