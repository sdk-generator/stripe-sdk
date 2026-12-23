<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentFlowsPrivatePaymentMethodsBilliePaymentMethodOptionsResourceCompanyDetailsRegistrationType;

final class PaymentFlowsPrivatePaymentMethodsBilliePaymentMethodOptionsResourceCompanyDetails extends DTO
{
    public PaymentFlowsPrivatePaymentMethodsBilliePaymentMethodOptionsResourceCompanyDetailsResourceCompanycc275e1c062c1019 $registered_address;

    #[Length(max: 5000), NullableField]
    public ?string $registered_name;

    #[Length(max: 5000), NullableField]
    public ?string $registration_number;

    public PaymentFlowsPrivatePaymentMethodsBilliePaymentMethodOptionsResourceCompanyDetailsRegistrationType $registration_type;

    #[Length(max: 5000), NullableField]
    public ?string $vat;
}
