<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\BillingFeedbackOption;
use \TypedArray\TypedCollection;

final class PortalSubscriptionCancellationReasonFeedbackOptions extends TypedCollection
{
    protected string|BillingFeedbackOption $type;
}
