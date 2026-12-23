<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\SupportedNetworks;
use \TypedArray\TypedCollection;

final class BankConnectionsResourceAccountNumberDetailsSupportedNetworks extends TypedCollection
{
    protected SupportedNetworks $type;
}
