<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\BillingCycleAnchor;

final class PostSubscriptionsSubscriptionResumeBodyBillingCycleAnchor extends DTO
{
    #[Required]
    public BillingCycleAnchor $type;
}
