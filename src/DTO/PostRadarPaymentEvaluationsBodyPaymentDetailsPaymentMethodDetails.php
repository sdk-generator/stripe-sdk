<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PostRadarPaymentEvaluationsBodyPaymentDetailsPaymentMethodDetails extends DTO
{
    public PostRadarPaymentEvaluationsBodyPaymentDetailsPaymentMethodDetailsBillingDetails $billing_details;

    #[Required, Length(max: 5000)]
    public string $payment_method;
}
