<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\InsightsResourcesPaymentEvaluationUserInterventionRaisedType;

final class InsightsResourcesPaymentEvaluationUserInterventionRaised extends DTO
{
    public InsightsResourcesPaymentEvaluationUserInterventionRaisedCustom $custom;

    #[Required, Length(max: 5000)]
    public string $key;

    #[Required]
    public InsightsResourcesPaymentEvaluationUserInterventionRaisedType $type;
}
