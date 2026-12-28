<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Issuing\Authorizations\Post\RiskAssessment;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\TestHelpers\Issuing\Authorizations\Post\RiskAssessment\FraudRiskLevel;

final class FraudRisk extends DTO
{
    #[Required]
    public FraudRiskLevel $level;

    public float $score;
}
