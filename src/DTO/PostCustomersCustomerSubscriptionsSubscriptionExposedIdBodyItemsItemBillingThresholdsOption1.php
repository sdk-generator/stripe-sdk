<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyItemsItemBillingThresholdsOption1 extends DTO
{
    #[Required]
    public int $usage_gte;
}
