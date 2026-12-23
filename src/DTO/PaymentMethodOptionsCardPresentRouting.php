<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\RequestedPriority;

final class PaymentMethodOptionsCardPresentRouting extends DTO
{
    public ?RequestedPriority $requested_priority;
}
