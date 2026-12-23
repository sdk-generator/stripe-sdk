<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\ApplicationFee;
use \TypedArray\TypedCollection;

final class GetApplicationFeesResponse200Data extends TypedCollection
{
    protected ApplicationFee $type;
}
