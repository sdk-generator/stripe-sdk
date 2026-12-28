<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Radar\PaymentEvaluations\Post\PaymentDetails;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Radar\PaymentEvaluations\Post\PaymentDetails\PaymentMethodDetails\BillingDetails;

final class PaymentMethodDetails extends DTO
{
    public BillingDetails $billing_details;

    #[Required, Length(max: 5000)]
    public string $payment_method;
}
