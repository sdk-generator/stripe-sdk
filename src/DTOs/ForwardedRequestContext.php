<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ForwardedRequestContext extends DTO
{
    #[Required]
    public int $destination_duration;

    #[Required, Length(max: 5000)]
    public string $destination_ip_address;
}
