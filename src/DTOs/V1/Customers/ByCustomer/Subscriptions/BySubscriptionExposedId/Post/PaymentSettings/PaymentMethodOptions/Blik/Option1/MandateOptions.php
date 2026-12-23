<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodOptions\Blik\Option1;

use \SDKRuntime\Models\DTO;

final class MandateOptions extends DTO
{
    public int $expires_at;
}
