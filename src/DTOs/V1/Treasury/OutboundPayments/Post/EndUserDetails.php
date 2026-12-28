<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Treasury\OutboundPayments\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class EndUserDetails extends DTO
{
    public string $ip_address;

    #[Required]
    public bool $present;
}
