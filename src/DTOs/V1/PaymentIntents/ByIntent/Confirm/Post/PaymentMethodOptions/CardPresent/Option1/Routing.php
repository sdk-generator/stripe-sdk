<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\CardPresent\Option1;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\CardPresent\Option1\RoutingRequestedPriority;

final class Routing extends DTO
{
    public RoutingRequestedPriority $requested_priority;
}
