<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\VerificationSessionRedactionStatus;

final class VerificationSessionRedaction extends DTO
{
    #[Required]
    public VerificationSessionRedactionStatus $status;
}
