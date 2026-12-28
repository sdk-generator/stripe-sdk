<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentIntentPaymentMethodOptionsMandateOptionsBlikType;

final class SetupIntentPaymentMethodOptionsMandateOptionsBlik extends DTO
{
    public ?int $expires_at;

    public ?PaymentIntentPaymentMethodOptionsMandateOptionsBlikType $type;
}
