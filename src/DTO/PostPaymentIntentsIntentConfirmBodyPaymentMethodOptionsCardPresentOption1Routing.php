<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\RequestedPriority;

final class PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsCardPresentOption1Routing extends DTO
{
    public RequestedPriority $requested_priority;
}
