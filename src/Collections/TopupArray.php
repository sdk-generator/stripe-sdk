<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Topup;
use \TypedArray\TypedCollection;

final class TopupArray extends TypedCollection
{
    protected Topup $type;
}
