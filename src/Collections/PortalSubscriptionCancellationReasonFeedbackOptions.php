<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Billing\FeedbackOption;
use \TypedArray\TypedCollection;

final class PortalSubscriptionCancellationReasonFeedbackOptions extends TypedCollection
{
    protected string|FeedbackOption $type;
}
