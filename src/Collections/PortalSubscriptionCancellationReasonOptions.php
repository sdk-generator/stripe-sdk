<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\Options;
use \TypedArray\TypedCollection;

final class PortalSubscriptionCancellationReasonOptions extends TypedCollection
{
    protected Options $type;
}
