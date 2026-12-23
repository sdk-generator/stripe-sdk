<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\Fee;
use \TypedArray\TypedCollection;

final class BalanceTransactionFeeDetails extends TypedCollection
{
    protected Fee $type;
}
