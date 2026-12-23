<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodOptions\Payto\Option1;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodOptions\Payto\Option1\MandateOptionsPurpose;

final class MandateOptions extends DTO
{
    public int $amount;

    public MandateOptionsPurpose $purpose;
}
