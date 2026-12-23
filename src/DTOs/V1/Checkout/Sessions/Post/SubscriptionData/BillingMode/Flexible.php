<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\SubscriptionData\BillingMode;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\ProrationDiscounts;

final class Flexible extends DTO
{
    public ProrationDiscounts $proration_discounts;
}
