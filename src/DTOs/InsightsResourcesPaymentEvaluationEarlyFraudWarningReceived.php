<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\InsightsResourcesPaymentEvaluationEarlyFraudWarningReceivedFraudType;

final class InsightsResourcesPaymentEvaluationEarlyFraudWarningReceived extends DTO
{
    #[Required]
    public InsightsResourcesPaymentEvaluationEarlyFraudWarningReceivedFraudType $fraud_type;
}
