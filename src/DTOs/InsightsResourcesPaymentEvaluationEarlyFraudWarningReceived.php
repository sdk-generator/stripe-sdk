<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\FraudType;

final class InsightsResourcesPaymentEvaluationEarlyFraudWarningReceived extends DTO
{
    #[Required]
    public FraudType $fraud_type;
}
