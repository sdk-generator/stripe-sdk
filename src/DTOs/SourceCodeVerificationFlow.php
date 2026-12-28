<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class SourceCodeVerificationFlow extends DTO
{
    #[Required]
    public int $attempts_remaining;

    #[Required, Length(max: 5000)]
    public string $status;
}
