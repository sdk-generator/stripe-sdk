<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Billing\FeedbackOption;
use \TypedArray\TypedCollection;

final class GetBillingFeedbackOptionsResponse200Data extends TypedCollection
{
    protected FeedbackOption $type;
}
