<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Level2;

final class PostTestHelpersIssuingAuthorizationsBodyRiskAssessmentFraudRisk extends DTO
{
    #[Required]
    public Level2 $level;

    public float $score;
}
