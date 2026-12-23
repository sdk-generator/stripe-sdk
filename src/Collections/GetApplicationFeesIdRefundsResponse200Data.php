<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\FeeRefund;
use \TypedArray\TypedCollection;

final class GetApplicationFeesIdRefundsResponse200Data extends TypedCollection
{
    protected FeeRefund $type;
}
