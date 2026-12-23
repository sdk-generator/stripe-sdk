<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Code;

final class AccountRequirementsError extends DTO
{
    #[Required]
    public Code $code;

    #[Required, Length(max: 5000)]
    public string $reason;

    #[Required, Length(max: 5000)]
    public string $requirement;
}
