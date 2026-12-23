<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\InactiveReason;

final class CardMandatePaymentMethodDetailsIndia extends DTO
{
    public ?InactiveReason $inactive_reason;
}
