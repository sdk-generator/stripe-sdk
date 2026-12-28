<?php
declare(strict_types=1);

namespace StripeSDK\Collections\PortalSubscriptionUpdate;

use \StripeSDK\Enums\PortalSubscriptionUpdateDefaultAllowedUpdates;
use \TypedArray\TypedCollection;

final class DefaultAllowedUpdates extends TypedCollection
{
    protected PortalSubscriptionUpdateDefaultAllowedUpdates $type;
}
