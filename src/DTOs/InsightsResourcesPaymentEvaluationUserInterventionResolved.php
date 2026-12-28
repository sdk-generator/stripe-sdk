<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\InsightsResourcesPaymentEvaluationUserInterventionResolvedOutcome;

final class InsightsResourcesPaymentEvaluationUserInterventionResolved extends DTO
{
    #[Required, Length(max: 5000)]
    public string $key;

    public ?InsightsResourcesPaymentEvaluationUserInterventionResolvedOutcome $outcome;
}
