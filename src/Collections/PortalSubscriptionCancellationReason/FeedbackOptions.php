<?php
declare(strict_types=1);

namespace StripeSDK\Collections\PortalSubscriptionCancellationReason;

use \StripeSDK\DTOs\Billing\FeedbackOption;
use \TypedArray\TypedCollection;

final class FeedbackOptions extends TypedCollection
{
    protected string|FeedbackOption $type;
}
