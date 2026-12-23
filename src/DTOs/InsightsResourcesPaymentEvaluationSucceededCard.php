<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    InsightsResourcesPaymentEvaluationSucceededCardAddressLine1Check,
    InsightsResourcesPaymentEvaluationSucceededCardAddressPostalCodeCheck,
    InsightsResourcesPaymentEvaluationSucceededCardCvcCheck
};

final class InsightsResourcesPaymentEvaluationSucceededCard extends DTO
{
    #[Required]
    public InsightsResourcesPaymentEvaluationSucceededCardAddressLine1Check $address_line1_check;

    #[Required]
    public InsightsResourcesPaymentEvaluationSucceededCardAddressPostalCodeCheck $address_postal_code_check;

    #[Required]
    public InsightsResourcesPaymentEvaluationSucceededCardCvcCheck $cvc_check;
}
