<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{Network5, RequestThreeDSecure};

final class SetupIntentPaymentMethodOptionsCard extends DTO
{
    public ?SetupIntentPaymentMethodOptionsCardMandateOptions $mandate_options;

    public ?Network5 $network;

    public ?RequestThreeDSecure $request_three_d_secure;
}
