<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Issuing\Authorizations\Post\RiskAssessment;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Level2;

final class FraudRisk extends DTO
{
    #[Required]
    public Level2 $level;

    public float $score;
}
