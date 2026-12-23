<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Refund;
use \TypedArray\TypedCollection;

final class GetChargesChargeRefundsResponse200Data extends TypedCollection
{
    protected Refund $type;
}
