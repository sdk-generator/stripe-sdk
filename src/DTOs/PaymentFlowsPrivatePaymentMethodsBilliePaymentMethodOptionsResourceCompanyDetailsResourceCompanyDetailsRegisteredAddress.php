<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class PaymentFlowsPrivatePaymentMethodsBilliePaymentMethodOptionsResourceCompanyDetailsResourceCompanyDetailsRegisteredAddress extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $city;

    #[Length(max: 5000), NullableField]
    public ?string $country;

    #[Length(max: 5000), NullableField]
    public ?string $line1;

    #[Length(max: 5000), NullableField]
    public ?string $line2;

    #[Length(max: 5000), NullableField]
    public ?string $postal_code;

    #[Length(max: 5000), NullableField]
    public ?string $state;
}
