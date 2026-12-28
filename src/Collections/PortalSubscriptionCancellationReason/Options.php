<?php
declare(strict_types=1);

namespace StripeSDK\Collections\PortalSubscriptionCancellationReason;

use \StripeSDK\Enums\PortalSubscriptionCancellationReasonOptions;
use \TypedArray\TypedCollection;

final class Options extends TypedCollection
{
    protected PortalSubscriptionCancellationReasonOptions $type;
}
