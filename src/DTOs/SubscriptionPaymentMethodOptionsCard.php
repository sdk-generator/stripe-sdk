<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    SubscriptionPaymentMethodOptionsCardNetwork, SubscriptionPaymentMethodOptionsCardRequestThreeDSecure
};

final class SubscriptionPaymentMethodOptionsCard extends DTO
{
    public InvoiceMandateOptionsCard $mandate_options;

    public ?SubscriptionPaymentMethodOptionsCardNetwork $network;

    public ?SubscriptionPaymentMethodOptionsCardRequestThreeDSecure $request_three_d_secure;
}
