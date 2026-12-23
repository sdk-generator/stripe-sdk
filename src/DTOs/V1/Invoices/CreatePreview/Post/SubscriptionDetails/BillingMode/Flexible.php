<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\SubscriptionDetails\BillingMode;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Invoices\CreatePreview\Post\SubscriptionDetails\BillingMode\FlexibleProrationDiscounts;

final class Flexible extends DTO
{
    public FlexibleProrationDiscounts $proration_discounts;
}
