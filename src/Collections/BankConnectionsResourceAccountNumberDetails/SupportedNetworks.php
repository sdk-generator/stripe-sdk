<?php
declare(strict_types=1);

namespace StripeSDK\Collections\BankConnectionsResourceAccountNumberDetails;

use \StripeSDK\Enums\BankConnectionsResourceAccountNumberDetailsSupportedNetworks;
use \TypedArray\TypedCollection;

final class SupportedNetworks extends TypedCollection
{
    protected BankConnectionsResourceAccountNumberDetailsSupportedNetworks $type;
}
