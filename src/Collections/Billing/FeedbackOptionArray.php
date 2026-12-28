<?php
declare(strict_types=1);

namespace StripeSDK\Collections\Billing;

use \StripeSDK\DTOs\Billing\FeedbackOption;
use \TypedArray\TypedCollection;

final class FeedbackOptionArray extends TypedCollection
{
    protected FeedbackOption $type;
}
