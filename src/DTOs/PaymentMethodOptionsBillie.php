<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\CheckoutAffirmPaymentMethodOptionsCaptureMethod;

final class PaymentMethodOptionsBillie extends DTO
{
    public CheckoutAffirmPaymentMethodOptionsCaptureMethod $capture_method;

    public PaymentFlowsPrivatePaymentMethodsBilliePaymentMethodOptionsResourceCompanyDetails $company_details;

    #[Length(max: 5000), NullableField]
    public ?string $reference;
}
