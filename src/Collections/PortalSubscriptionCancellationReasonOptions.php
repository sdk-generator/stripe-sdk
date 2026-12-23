<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\PortalSubscriptionCancellationReasonOptions as PortalSubscriptionCancellationReasonOptions2;
use \TypedArray\TypedCollection;

final class PortalSubscriptionCancellationReasonOptions extends TypedCollection
{
    protected PortalSubscriptionCancellationReasonOptions2 $type;
}
