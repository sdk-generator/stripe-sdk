<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\IssuingTransactionFlightDataLeg;
use \TypedArray\TypedCollection;

final class IssuingTransactionFlightDataSegments extends TypedCollection
{
    protected IssuingTransactionFlightDataLeg $type;
}
