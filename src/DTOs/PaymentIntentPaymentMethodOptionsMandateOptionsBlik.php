<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\MandateBlikType;

final class PaymentIntentPaymentMethodOptionsMandateOptionsBlik extends DTO
{
    public ?int $expires_at;

    public ?MandateBlikType $type;
}
