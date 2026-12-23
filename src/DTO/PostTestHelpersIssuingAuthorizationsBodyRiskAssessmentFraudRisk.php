<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\RiskLevel;

final class PostTestHelpersIssuingAuthorizationsBodyRiskAssessmentFraudRisk extends DTO
{
    #[Required]
    public RiskLevel $level;

    public float $score;
}
