<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\DefaultAllowedUpdates;
use \TypedArray\TypedCollection;

final class PortalSubscriptionUpdateDefaultAllowedUpdates extends TypedCollection
{
    protected DefaultAllowedUpdates $type;
}
