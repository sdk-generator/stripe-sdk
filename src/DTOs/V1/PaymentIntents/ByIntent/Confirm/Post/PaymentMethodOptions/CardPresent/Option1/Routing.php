<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\CardPresent\Option1;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\RequestedPriority;

final class Routing extends DTO
{
    public RequestedPriority $requested_priority;
}
