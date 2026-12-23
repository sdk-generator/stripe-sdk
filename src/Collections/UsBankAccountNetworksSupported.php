<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\UsBankAccountNetworksSupported as UsBankAccountNetworksSupported2;
use \TypedArray\TypedCollection;

final class UsBankAccountNetworksSupported extends TypedCollection
{
    protected UsBankAccountNetworksSupported2 $type;
}
