<?php
declare(strict_types=1);

namespace StripeSDK\Collections\Climate;

use \StripeSDK\DTOs\Climate\Order;
use \TypedArray\TypedCollection;

final class OrderArray extends TypedCollection
{
    protected Order $type;
}
