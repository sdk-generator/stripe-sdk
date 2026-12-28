<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Subscriptions\BySubscription\Migrate\Post\BillingMode;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\SubscriptionsResourceBillingModeFlexibleProrationDiscounts;

final class Flexible extends DTO
{
    public SubscriptionsResourceBillingModeFlexibleProrationDiscounts $proration_discounts;
}
