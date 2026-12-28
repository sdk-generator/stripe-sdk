<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Issuing\Authorizations\Post\RiskAssessment;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\TestHelpers\Issuing\Authorizations\Post\RiskAssessment\CardTestingRiskLevel;

final class MerchantDisputeRisk extends DTO
{
    public int $dispute_rate;

    #[Required]
    public CardTestingRiskLevel $level;
}
