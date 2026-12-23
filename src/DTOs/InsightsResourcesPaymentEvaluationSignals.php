<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class InsightsResourcesPaymentEvaluationSignals extends DTO
{
    public ?InsightsResourcesPaymentEvaluationSignalV2 $early_fraud_warning;

    public ?InsightsResourcesPaymentEvaluationSignalV2 $fraudulent_dispute;

    #[Required]
    public InsightsResourcesPaymentEvaluationSignalV2 $fraudulent_payment;
}
