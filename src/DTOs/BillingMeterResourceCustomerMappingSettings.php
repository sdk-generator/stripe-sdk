<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class BillingMeterResourceCustomerMappingSettings extends DTO
{
    #[Required, Length(max: 5000)]
    public string $event_payload_key;

    #[Wire('type')]
    public const string TYPE = 'by_id';
}
