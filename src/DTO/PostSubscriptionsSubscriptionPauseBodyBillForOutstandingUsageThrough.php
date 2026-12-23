<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type115;

final class PostSubscriptionsSubscriptionPauseBodyBillForOutstandingUsageThrough extends DTO
{
    #[Required]
    public Type115 $type;
}
