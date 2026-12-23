<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\BillingFeedbackOption;
use \TypedArray\TypedCollection;

final class GetBillingFeedbackOptionsResponse200Data extends TypedCollection
{
    protected BillingFeedbackOption $type;
}
