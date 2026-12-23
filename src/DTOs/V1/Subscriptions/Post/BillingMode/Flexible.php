<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Subscriptions\Post\BillingMode;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Subscriptions\Post\BillingMode\FlexibleProrationDiscounts;

final class Flexible extends DTO
{
    public FlexibleProrationDiscounts $proration_discounts;
}
