<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Status55;

final class VerificationSessionRedaction extends DTO
{
    #[Required]
    public Status55 $status;
}
