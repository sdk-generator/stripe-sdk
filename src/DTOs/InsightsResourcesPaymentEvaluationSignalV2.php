<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\InsightsResourcesPaymentEvaluationSignalV2RiskLevel;

final class InsightsResourcesPaymentEvaluationSignalV2 extends DTO
{
    #[Required]
    public int $evaluated_at;

    #[Required]
    public InsightsResourcesPaymentEvaluationSignalV2RiskLevel $risk_level;

    public ?float $score;
}
