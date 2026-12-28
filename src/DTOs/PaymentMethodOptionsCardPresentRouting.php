<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentMethodOptionsCardPresentRoutingRequestedPriority;

final class PaymentMethodOptionsCardPresentRouting extends DTO
{
    public ?PaymentMethodOptionsCardPresentRoutingRequestedPriority $requested_priority;
}
