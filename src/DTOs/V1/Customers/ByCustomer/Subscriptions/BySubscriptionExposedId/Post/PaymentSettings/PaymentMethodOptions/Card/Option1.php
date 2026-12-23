<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodOptions\Card;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodOptions\Card\Option1\MandateOptions;
use \StripeSDK\Enums\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodOptions\Card\{
    Option1Network, Option1RequestThreeDSecure
};

final class Option1 extends DTO
{
    public MandateOptions $mandate_options;

    #[Length(max: 5000)]
    public Option1Network $network;

    public Option1RequestThreeDSecure $request_three_d_secure;
}
