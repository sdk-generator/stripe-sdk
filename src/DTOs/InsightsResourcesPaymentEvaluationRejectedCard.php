<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    InsightsResourcesPaymentEvaluationRejectedCardAddressLine1Check,
    InsightsResourcesPaymentEvaluationRejectedCardAddressPostalCodeCheck,
    InsightsResourcesPaymentEvaluationRejectedCardCvcCheck, InsightsResourcesPaymentEvaluationRejectedCardReason
};

final class InsightsResourcesPaymentEvaluationRejectedCard extends DTO
{
    #[Required]
    public InsightsResourcesPaymentEvaluationRejectedCardAddressLine1Check $address_line1_check;

    #[Required]
    public InsightsResourcesPaymentEvaluationRejectedCardAddressPostalCodeCheck $address_postal_code_check;

    #[Required]
    public InsightsResourcesPaymentEvaluationRejectedCardCvcCheck $cvc_check;

    #[Required]
    public InsightsResourcesPaymentEvaluationRejectedCardReason $reason;
}
