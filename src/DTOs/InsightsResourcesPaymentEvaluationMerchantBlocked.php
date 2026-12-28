<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\InsightsResourcesPaymentEvaluationMerchantBlockedReason;

final class InsightsResourcesPaymentEvaluationMerchantBlocked extends DTO
{
    #[Required]
    public InsightsResourcesPaymentEvaluationMerchantBlockedReason $reason;
}
