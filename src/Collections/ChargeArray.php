<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Charge;
use \TypedArray\TypedCollection;

final class ChargeArray extends TypedCollection
{
    protected Charge $type;
}
