<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Capability;
use \TypedArray\TypedCollection;

final class GetAccountsAccountCapabilitiesResponse200Data extends TypedCollection
{
    protected Capability $type;
}
