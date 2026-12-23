<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\AllowedUpdates;
use \TypedArray\TypedCollection;

final class PortalCustomerUpdateAllowedUpdates extends TypedCollection
{
    protected AllowedUpdates $type;
}
