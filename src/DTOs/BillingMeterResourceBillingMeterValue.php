<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class BillingMeterResourceBillingMeterValue extends DTO
{
    #[Required, Length(max: 5000)]
    public string $event_payload_key;
}
