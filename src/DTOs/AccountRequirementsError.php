<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\AccountRequirementsErrorCode;

final class AccountRequirementsError extends DTO
{
    #[Required]
    public AccountRequirementsErrorCode $code;

    #[Required, Length(max: 5000)]
    public string $reason;

    #[Required, Length(max: 5000)]
    public string $requirement;
}
