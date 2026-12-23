<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type50;

final class PaymentIntentPaymentMethodOptionsMandateOptionsBlik extends DTO
{
    public ?int $expires_at;

    public ?Type50 $type;
}
