<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\CardMandatePaymentMethodDetailsIndiaInactiveReason;

final class CardMandatePaymentMethodDetailsIndia extends DTO
{
    public ?CardMandatePaymentMethodDetailsIndiaInactiveReason $inactive_reason;
}
