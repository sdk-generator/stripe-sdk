<?php
declare(strict_types=1);

namespace StripeSDK\Collections\PortalCustomerUpdate;

use \StripeSDK\Enums\PortalCustomerUpdateAllowedUpdates;
use \TypedArray\TypedCollection;

final class AllowedUpdates extends TypedCollection
{
    protected PortalCustomerUpdateAllowedUpdates $type;
}
