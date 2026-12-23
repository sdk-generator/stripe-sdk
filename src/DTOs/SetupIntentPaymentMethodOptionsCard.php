<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    SetupIntentPaymentMethodOptionsCardNetwork, SetupIntentPaymentMethodOptionsCardRequestThreeDSecure
};

final class SetupIntentPaymentMethodOptionsCard extends DTO
{
    public ?SetupIntentPaymentMethodOptionsCardMandateOptions $mandate_options;

    public ?SetupIntentPaymentMethodOptionsCardNetwork $network;

    public ?SetupIntentPaymentMethodOptionsCardRequestThreeDSecure $request_three_d_secure;
}
