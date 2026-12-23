<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\FeeRefund;
use \TypedArray\TypedCollection;

final class ApplicationFeeRefundsData extends TypedCollection
{
    protected FeeRefund $type;
}
