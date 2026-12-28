<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodOptions\Card;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodOptions\Card\Option1\MandateOptions;
use \StripeSDK\Enums\{
    CheckoutCardPaymentMethodOptionsRequestThreeDSecure, PaymentIntentPaymentMethodOptionsCardNetwork
};

final class Option1 extends DTO
{
    public MandateOptions $mandate_options;

    #[Length(max: 5000)]
    public PaymentIntentPaymentMethodOptionsCardNetwork $network;

    public CheckoutCardPaymentMethodOptionsRequestThreeDSecure $request_three_d_secure;
}
