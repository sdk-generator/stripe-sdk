<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\SubscriptionData\BillingMode;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\SubscriptionsResourceBillingModeFlexibleProrationDiscounts;

final class Flexible extends DTO
{
    public SubscriptionsResourceBillingModeFlexibleProrationDiscounts $proration_discounts;
}
