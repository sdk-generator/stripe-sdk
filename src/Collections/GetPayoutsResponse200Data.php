<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Payout;
use \TypedArray\TypedCollection;

final class GetPayoutsResponse200Data extends TypedCollection
{
    protected Payout $type;
}
