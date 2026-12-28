<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\InsightsResourcesPaymentEvaluationRefundedReason;

final class InsightsResourcesPaymentEvaluationRefunded extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public string $currency;

    #[Required]
    public InsightsResourcesPaymentEvaluationRefundedReason $reason;
}
