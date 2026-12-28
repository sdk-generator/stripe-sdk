<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class IssuingNetworkTokenAddress extends DTO
{
    #[Required, Length(max: 5000)]
    public string $line1;

    #[Required, Length(max: 5000)]
    public string $postal_code;
}
