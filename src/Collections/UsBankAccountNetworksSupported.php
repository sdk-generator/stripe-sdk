<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\Supported;
use \TypedArray\TypedCollection;

final class UsBankAccountNetworksSupported extends TypedCollection
{
    protected Supported $type;
}
