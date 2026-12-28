<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    CheckoutCardPaymentMethodOptionsRequestThreeDSecure, PaymentIntentPaymentMethodOptionsCardNetwork
};

final class SetupIntentPaymentMethodOptionsCard extends DTO
{
    public ?SetupIntentPaymentMethodOptionsCardMandateOptions $mandate_options;

    public ?PaymentIntentPaymentMethodOptionsCardNetwork $network;

    public ?CheckoutCardPaymentMethodOptionsRequestThreeDSecure $request_three_d_secure;
}
