<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DisputeEvidenceDetails extends DTO
{
    public ?int $due_by;

    #[Required]
    public DisputeEnhancedEligibility $enhanced_eligibility;

    #[Required]
    public bool $has_evidence;

    #[Required]
    public bool $past_due;

    #[Required]
    public int $submission_count;
}
