<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    InsightsResourcesPaymentEvaluationRejectedCardAddressLine1Check,
    InsightsResourcesPaymentEvaluationRejectedCardAddressPostalCodeCheck,
    InsightsResourcesPaymentEvaluationRejectedCardCvcCheck
};

final class PaymentsPrimitivesPaymentRecordsResourcePaymentMethodCardDetailsResourceChecks extends DTO
{
    public ?InsightsResourcesPaymentEvaluationRejectedCardAddressLine1Check $address_line1_check;

    public ?InsightsResourcesPaymentEvaluationRejectedCardAddressPostalCodeCheck $address_postal_code_check;

    public ?InsightsResourcesPaymentEvaluationRejectedCardCvcCheck $cvc_check;
}
