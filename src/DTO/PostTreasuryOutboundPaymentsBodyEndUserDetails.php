<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PostTreasuryOutboundPaymentsBodyEndUserDetails extends DTO
{
    public string $ip_address;

    #[Required]
    public bool $present;
}
