<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\Feedback;
use \TypedArray\TypedCollection;

final class PortalSubscriptionCancellationReasonOptions extends TypedCollection
{
    protected Feedback $type;
}
