<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Refund;
use \TypedArray\TypedCollection;

final class ChargeRefundsData extends TypedCollection
{
    protected Refund $type;
}
