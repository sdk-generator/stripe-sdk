<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Status53;

final class VerificationSessionRedaction extends DTO
{
    #[Required]
    public Status53 $status;
}
