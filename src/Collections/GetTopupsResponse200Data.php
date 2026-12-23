<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Topup;
use \TypedArray\TypedCollection;

final class GetTopupsResponse200Data extends TypedCollection
{
    protected Topup $type;
}
