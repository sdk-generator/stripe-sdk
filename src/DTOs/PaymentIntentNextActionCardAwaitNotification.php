<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class PaymentIntentNextActionCardAwaitNotification extends DTO
{
    public ?int $charge_attempt_at;

    public ?bool $customer_approval_required;
}
