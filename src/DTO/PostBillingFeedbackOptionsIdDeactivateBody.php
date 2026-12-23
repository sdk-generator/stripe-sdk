<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostBillingFeedbackOptionsIdDeactivateBody extends DTO
{
    public StringMap $expand;
}
