<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DisputeEnhancedEvidenceVisaCompliance extends DTO
{
    #[Required]
    public bool $fee_acknowledged;
}
