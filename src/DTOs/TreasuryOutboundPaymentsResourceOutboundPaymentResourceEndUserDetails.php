<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class TreasuryOutboundPaymentsResourceOutboundPaymentResourceEndUserDetails extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $ip_address;

    #[Required]
    public bool $present;
}
