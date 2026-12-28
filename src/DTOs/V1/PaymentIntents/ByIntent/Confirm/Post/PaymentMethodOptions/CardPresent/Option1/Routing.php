<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\CardPresent\Option1;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentMethodOptionsCardPresentRoutingRequestedPriority;

final class Routing extends DTO
{
    public PaymentMethodOptionsCardPresentRoutingRequestedPriority $requested_priority;
}
