<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Fee;
use \TypedArray\TypedCollection;

final class BalanceTransactionFeeDetails extends TypedCollection
{
    protected Fee $type;
}
