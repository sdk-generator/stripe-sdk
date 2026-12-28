<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\ApplicationFee;
use \TypedArray\TypedCollection;

final class ApplicationFeeArray extends TypedCollection
{
    protected ApplicationFee $type;
}
