<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\Refund;
use \TypedArray\TypedCollection;

final class GetChargesChargeRefundsResponse200Data extends TypedCollection
{
    protected Refund $type;
}
