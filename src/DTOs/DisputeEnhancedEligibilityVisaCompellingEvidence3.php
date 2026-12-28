<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\DisputeEnhancedEligibilityVisaCompellingEvidence3\RequiredActions;
use \StripeSDK\Enums\DisputeEnhancedEligibilityVisaCompellingEvidence3Status;

final class DisputeEnhancedEligibilityVisaCompellingEvidence3 extends DTO
{
    #[Required]
    public RequiredActions $required_actions;

    #[Required]
    public DisputeEnhancedEligibilityVisaCompellingEvidence3Status $status;
}
