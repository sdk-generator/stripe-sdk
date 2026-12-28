<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class InsightsResourcesPaymentEvaluationPaymentMethodDetails extends DTO
{
    public ?InsightsResourcesPaymentEvaluationBillingDetails $billing_details;

    #[Required]
    public string|PaymentMethod $payment_method;
}
