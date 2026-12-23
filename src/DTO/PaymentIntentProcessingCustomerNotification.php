<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PaymentIntentProcessingCustomerNotification extends DTO
{
    public ?bool $approval_requested;

    public ?int $completes_at;
}
