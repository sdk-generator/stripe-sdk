<?php
declare(strict_types=1);

namespace StripeSDK\Collections\UsBankAccountNetworks;

use \StripeSDK\Enums\UsBankAccountNetworksSupported;
use \TypedArray\TypedCollection;

final class Supported extends TypedCollection
{
    protected UsBankAccountNetworksSupported $type;
}
