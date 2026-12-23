<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\PortalSubscriptionUpdateDefaultAllowedUpdatesItem;
use \TypedArray\TypedCollection;

final class PortalSubscriptionUpdateDefaultAllowedUpdates extends TypedCollection
{
    protected PortalSubscriptionUpdateDefaultAllowedUpdatesItem $type;
}
